<?php

namespace App\Services;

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

class BannerService
{
    use FileTrait;

    private const RESERVATION_MINUTES = 15;

    public function __construct(private readonly OrderService $orderService) {}

    public function save(User $user, array $data, ?Banner $banner = null)
    {
        $months = (int) $data['months'];

        $storedPaths = [];

        try {
            $order = DB::transaction(function () use ($user, $data, $banner, $months, &$storedPaths) {
                $lockedBanner = $banner ? Banner::query()->lockForUpdate()->findOrFail($banner->id) : null;

                if ($lockedBanner) {
                    $hasPendingOrder = $lockedBanner->orders()->where('status', '!=', 'CONFIRMED')
                        ->where('created_at', '>=', now()->subMinutes(self::RESERVATION_MINUTES))->exists();

                    if ($hasPendingOrder)  throw ValidationException::withMessages([
                        'forbidden' => __('There is already an unpaid order for this banner.'),
                    ]);
                }

                $groupId = $lockedBanner ? $lockedBanner->banner_group_id : $data['banner_group_id'];
                $group = BannerGroup::query()->lockForUpdate()->findOrFail($groupId);

                $startsAt = Carbon::parse($data['starts_at'])->startOfDay();

                if (!in_array($startsAt->toDateString(), array_column($this->getAvailableStartDates($group), 'date'), true)) {
                    throw ValidationException::withMessages([
                        'starts_at' => __('The selected date is no longer available. Please refresh the list of dates.'),
                    ]);
                }

                $amount = (int) $group->price * $months;

                if ($lockedBanner) $banner = $lockedBanner;
                else {
                    $banner = Banner::query()->create([
                        'user_id' => $user->id,
                        'banner_group_id' => $group->id,
                        'name' => $data['name'],
                        'url' => $data['url'],
                        'starts_at' => $startsAt->toDateString(),
                        'ends_at' => null,
                        'moderation' => true,
                    ]);

                    $time = time();
                    foreach ($data['images'] as $format => $image) {
                        $path = $this->saveFile($image, 'banners', 'banner', "{$banner->id}_{$format}", $time);

                        if (!$path) throw new RuntimeException(__('Failed to save the banner image.'));

                        $storedPaths[] = $path;
                    }
                }

                return $this->orderService->createOrder($user, $banner, $amount, $data['method'], $months);
            });
        } catch (Throwable $e) {
            if ($storedPaths) Storage::disk('public')->delete($storedPaths);

            throw $e;
        }

        return $this->orderService->initializePayment($order);
    }

    public function getAvailableStartDates(BannerGroup $group): array
    {
        $today = today()->startOfDay();

        $dates = $group->banners()->whereNotNull('ends_at')->whereDate('ends_at', '>=', $today)
            ->limit($group->max_active)->pluck('ends_at');

        if ($dates->count() < $group->max_active) $dates->push($today->addDay());

        $dates = $dates->unique()->sort()->map(fn($date) => [
            'date' => $date->toDateString(),
            'label' => $date->translatedFormat('d F Y'),
            'caption' => $date->diffForHumans(),
        ]);

        //Carbon::parse($date)->toDateString()

        return $dates->toArray();
    }
}
