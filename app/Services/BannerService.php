<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

use App\Services\Payment\OrderService;
use App\Http\Traits\FileTrait;
use App\Models\Banner\Banner;
use App\Models\Banner\BannerGroup;
use App\Models\User\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class BannerService
{
    use FileTrait;

    private const RESERVATION_MINUTES = 15;
    private const INVALID_STATUSES = ['CONFIRMED', 'CANCELLED', 'EXPIRED', 'INIT_ERROR'];

    public function __construct(private readonly OrderService $orderService) {}

    public function save(User $user, array $data, ?Banner $banner = null)
    {
        Log::channel('banner')->info('Banner save started', [
            'user_id' => $user->id,
            'banner_id' => $banner?->id,
            'data' => array_diff_key($data, ['images' => true]),
            'images_keys' => isset($data['images']) ? array_keys($data['images']) : [],
        ]);

        $months = (int) $data['duration_months'];
        $method = PaymentMethod::from((int) $data['method_id']);
        $storedPaths = [];

        try {
            $order = DB::transaction(function () use ($user, $data, $banner, $months, $method, &$storedPaths) {
                $lockedBanner = $banner ? Banner::query()->lockForUpdate()->findOrFail($banner->id) : null;

                if ($lockedBanner) {
                    $hasPendingOrder = $lockedBanner->orders()->whereNotIn('status', self::INVALID_STATUSES)
                        ->where('created_at', '>=', now()->subMinutes(self::RESERVATION_MINUTES))->exists();

                    if ($hasPendingOrder) {
                        Log::channel('banner')->warning('Banner save aborted: pending order exists', [
                            'banner_id' => $lockedBanner->id,
                        ]);

                        throw ValidationException::withMessages([
                            'forbidden' => __('There is already an unpaid order for this banner.'),
                        ]);
                    }
                }

                $groupId = $lockedBanner ? $lockedBanner->banner_group_id : $data['banner_group_id'];
                $group = BannerGroup::query()->lockForUpdate()->findOrFail($groupId);

                $startsAt = Carbon::parse($data['starts_at'])->startOfDay();
                $availableDates = array_column($this->getAvailableStartDates($group), 'date');

                if (!in_array($startsAt->toDateString(), $availableDates, true)) {
                    Log::channel('banner')->warning('Banner save aborted: date unavailable', [
                        'requested_date' => $startsAt->toDateString(),
                        'available_dates' => $availableDates,
                        'group_id' => $group->id,
                    ]);

                    throw ValidationException::withMessages([
                        'starts_at' => __('The selected date is no longer available. Please refresh the list of dates.'),
                    ]);
                }

                $amount = (int) $group->price * $months;

                if ($lockedBanner) {
                    $banner = $lockedBanner;
                    Log::channel('banner')->info('Using existing locked banner', ['banner_id' => $banner->id]);
                } else {
                    $banner = Banner::query()->create([
                        'user_id' => $user->id,
                        'banner_group_id' => $group->id,
                        'name' => $data['name'],
                        'url' => $data['url'],
                        'starts_at' => $startsAt->toDateString(),
                        'ends_at' => null,
                        'moderation' => true,
                    ]);

                    Log::channel('banner')->info('Banner model created in transaction', ['banner_id' => $banner->id]);

                    $time = time();
                    foreach ($data['images'] as $format => $image) {
                        $path = $this->saveFile($image, 'banners', 'banner', "{$banner->id}_{$format}", $time);
                        if (!$path) throw new RuntimeException(__('Failed to save the banner image.'));

                        $storedPaths[] = $path;
                    }

                    Log::channel('banner')->info('Banner images saved', ['paths' => $storedPaths]);
                }

                $createdOrder = $this->orderService->createOrder($user, $banner, $amount, $method, $months);

                Log::channel('banner')->info('Order created in transaction', [
                    'order_id' => $createdOrder->id,
                    'banner_id' => $banner->id,
                    'amount' => $amount,
                ]);

                return $createdOrder;
            });
        } catch (Throwable $e) {
            Log::channel('banner')->error('Banner save failed, transaction rolled back', [
                'user_id' => $user->id,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'errors' => $e instanceof ValidationException ? $e->errors() : null,
                'stored_paths_to_delete' => $storedPaths,
                'trace' => $e->getTraceAsString(),
            ]);

            if ($storedPaths) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $e;
        }

        Log::channel('banner')->info('Initializing payment for order', ['order_id' => $order->id]);

        return $this->orderService->initializePayment($order);
    }

    public function getAvailableStartDates(BannerGroup $group): array
    {
        $tomorrow = today()->addDay()->startOfDay();
        $reservationLimit = now()->subMinutes(self::RESERVATION_MINUTES);

        $banners = $group->banners()
            ->with([
                'orders' => fn($query) => $query
                    ->where(function ($query) use ($reservationLimit) {
                        $query->where('status', 'CONFIRMED')
                            ->orWhere(function ($query) use ($reservationLimit) {
                                $query->whereNotIn('status', self::INVALID_STATUSES)
                                    ->where('created_at', '>=', $reservationLimit);
                            });
                    })
                    ->orderByDesc('created_at'),
            ])
            ->get();

        $availableDates = [];

        foreach ($banners as $banner) {
            $pendingOrder = $banner->orders->first(
                fn($order) => !in_array($order->status, self::INVALID_STATUSES, true)
            );

            if ($pendingOrder) {
                $baseDate = $banner->ends_at
                    ? Carbon::parse($banner->ends_at)
                    : Carbon::parse($banner->starts_at);

                $availableDates[] = $baseDate
                    ->addMonthsNoOverflow((int) $pendingOrder->months)
                    ->startOfDay();

                continue;
            }

            if ($banner->ends_at) {
                $availableDates[] = Carbon::parse($banner->ends_at)->startOfDay();
            }
        }

        // Каждое свободное место также доступно с завтрашнего дня.
        while (count($availableDates) < $group->max_active) {
            $availableDates[] = $tomorrow->copy();
        }

        // Не учитываем даты раньше завтрашнего дня.
        $availableDates = array_map(
            fn($date) => $date->lessThan($tomorrow) ? $tomorrow->copy() : $date,
            $availableDates
        );

        sort($availableDates);

        return collect(array_slice($availableDates, 0, $group->max_active))
            ->unique(fn($date) => $date->toDateString())
            ->map(fn($date) => [
                'date' => $date->toDateString(),
                'label' => $date->translatedFormat('d F Y'),
                'caption' => $date->diffForHumans(),
            ])
            ->values()
            ->toArray();
    }

    public function getActiveBanners(): Collection
    {
        static $banners = null;

        if ($banners === null) {
            $today = today();

            $banners = Banner::query()->where('moderation', false)
                ->whereDate('starts_at', '<=', $today)->whereDate('ends_at', '>', $today)
                ->inRandomOrder()->get()->groupBy('banner_group_id');
        }

        return $banners;
    }
}
