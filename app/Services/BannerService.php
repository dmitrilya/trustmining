<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

use App\Models\Banner\Banner;
use App\Models\Banner\BannerGroup;
use App\Models\Banner\BannerImage;
use App\Models\User\User;
use App\Services\Payment\OrderService;

class BannerService
{
    public function __construct(private readonly OrderService $orders) {}

    public function create(User $user, array $data)
    {
        $months = (int) $data['months'];
        $this->validateMonths($months);
        $this->validateMethod($data['method']);

        $startsAt = Carbon::parse($data['starts_at'])->startOfDay();

        if ($startsAt->lt(today())) throw ValidationException::withMessages([
            'starts_at' => 'Дата начала размещения уже прошла.',
        ]);

        $storedPaths = [];

        try {
            $order = DB::transaction(function () use ($user, $data, $months, $startsAt, &$storedPaths) {
                $group = BannerGroup::query()->lockForUpdate()->findOrFail($data['banner_group_id']);

                $this->validateImages($group, $data['images']);

                $endsAt = $startsAt->copy()->addMonthsNoOverflow($months);

                $availability = $this->getAvailability($group, $startsAt, $endsAt);

                if ($availability['available'] < 1) throw ValidationException::withMessages([
                    'banner_group_id' => 'На выбранный период в этой рекламной группе нет свободных мест.',
                ]);

                $amount = (int) $group->price * $months;

                if ($amount <= 0) throw ValidationException::withMessages([
                    'forbidden' => 'Некорректная стоимость размещения.',
                ]);

                $banner = Banner::query()->create([
                    'user_id' => $user->id,
                    'banner_group_id' => $group->id,
                    'name' => $data['name'],
                    'url' => $data['url'],
                    'starts_at' => $startsAt->toDateString(),
                    'ends_at' => null,
                    'moderation' => true,
                ]);

                foreach ($data['images'] as $device => $image) {
                    if (!$image instanceof UploadedFile) throw new RuntimeException(
                        'Некорректный файл изображения.'
                    );

                    $path = $image->store("banners/{$banner->id}", 'public');

                    if (!$path) throw new RuntimeException(
                        'Не удалось сохранить изображение баннера.'
                    );

                    $storedPaths[] = $path;

                    BannerImage::query()->create([
                        'banner_id' => $banner->id,
                        'device' => $device,
                        'path' => $path,
                    ]);
                }

                return $this->orders->createOrder($user, $banner, $amount, $data['method'], $months);
            });
        } catch (Throwable $e) {
            if ($storedPaths) Storage::disk('public')->delete($storedPaths);

            throw $e;
        }

        return $this->orders->initializePayment($order);
    }

    public function extend(User $user, Banner $banner, int $months, string $method)
    {
        $this->validateMonths($months);
        $this->validateMethod($method);

        if ((int) $banner->user_id !== (int) $user->id) abort(403);

        $order = DB::transaction(function () use ($user, $banner, $months, $method) {
            $lockedBanner = Banner::query()->lockForUpdate()->findOrFail($banner->id);
            $hasPendingOrder = $lockedBanner->orders()->whereIn('status', ['INIT', 'NEW', 'PENDING'])
                ->where('created_at', '>=', now()->subMinutes(15))->exists();

            if ($hasPendingOrder) throw ValidationException::withMessages([
                'forbidden' => 'У этого баннера уже есть неоплаченный заказ.',
            ]);

            $group = BannerGroup::query()->lockForUpdate()->findOrFail($lockedBanner->banner_group_id);

            $amount = (int) $group->price * $months;

            if ($amount <= 0) throw ValidationException::withMessages([
                'forbidden' => 'Некорректная стоимость размещения.',
            ]);

            if ($lockedBanner->ends_at && Carbon::parse($lockedBanner->ends_at)->startOfDay()->lte(today())) {
                $startsAt = today()->startOfDay();
                $endsAt = $startsAt->copy()->addMonthsNoOverflow($months);

                $availability = $this->getAvailability($group, $startsAt, $endsAt, $lockedBanner->id);

                if ($availability['available'] < 1) throw ValidationException::withMessages([
                    'months' => 'На выбранный период нет свободного места в рекламной группе.',
                ]);
            }

            return $this->orders->createOrder($user, $lockedBanner, $amount, $method, $months);
        });

        return $this->orders->initializePayment($order);
    }

    public function getAvailability(BannerGroup $group, Carbon $startsAt, Carbon $endsAt, ?int $excludeBannerId = null): array
    {
        $banners = $group->banners()->with([
            'orders' => fn($q) => $q->whereIn('status', ['INIT', 'NEW', 'PENDING'])
                ->where('created_at', '>=', now()->subMinutes(15))->latest()
        ])->when($excludeBannerId, fn($q) => $q->where('id', '!=', $excludeBannerId))->get();

        $events = [];

        foreach ($banners as $banner) {
            if ($banner->ends_at) {
                $periodStart = Carbon::parse($banner->starts_at)->startOfDay();
                $periodEnd = Carbon::parse($banner->ends_at)->startOfDay();
            } else {
                $order = $banner->orders->first();
                if (!$order || !$order->months) continue;

                $periodStart = Carbon::parse($banner->starts_at)->startOfDay();
                $periodEnd = $periodStart->copy()->addMonthsNoOverflow((int) $order->months);
            }

            if ($periodStart->lt($endsAt) && $periodEnd->gt($startsAt)) {
                $events[] = [
                    'date' => max($periodStart->timestamp, $startsAt->timestamp),
                    'change' => 1,
                ];

                $events[] = [
                    'date' => min($periodEnd->timestamp, $endsAt->timestamp),
                    'change' => -1,
                ];
            }
        }

        usort($events, fn($a, $b) => $a['date'] === $b['date'] ? $a['change'] <=> $b['change'] : $a['date'] <=> $b['date']);

        $occupied = 0;
        $peak = 0;

        foreach ($events as $event) {
            $occupied += $event['change'];
            $peak = max($peak, $occupied);
        }

        return [
            'capacity' => (int) $group->max_active,
            'occupied' => $peak,
            'available' => max(0, (int) $group->max_active - $peak),
        ];
    }

    private function validateImages(BannerGroup $group, array $images): void
    {
        $formats = $group->bannerGroupFormats()->get()->keyBy('device');

        foreach ($images as $device => $image) {
            $format = $formats->get($device);

            if (!$format) throw ValidationException::withMessages([
                "images.{$device}" => 'Этот формат изображения не поддерживается рекламной группой.',
            ]);

            if (!$image instanceof UploadedFile) throw ValidationException::withMessages([
                "images.{$device}" => 'Некорректное изображение.',
            ]);

            $size = @getimagesize($image->getRealPath());

            if (!$size || empty($size[0]) || empty($size[1])) throw ValidationException::withMessages([
                "images.{$device}" => 'Не удалось определить размеры изображения.',
            ]);

            $actualRatio = $size[0] / $size[1];
            $expectedRatio = $format->aspect_width / $format->aspect_height;

            $difference = abs($actualRatio - $expectedRatio) / $expectedRatio;

            if ($difference > 0.03) throw ValidationException::withMessages([
                "images.{$device}" => sprintf(
                    'Неверные пропорции изображения. Требуется %s:%s.',
                    $format->aspect_width,
                    $format->aspect_height
                ),
            ]);
        }
    }

    private function validateMonths(int $months): void
    {
        if ($months < 1 || $months > 24) throw ValidationException::withMessages([
            'months' => 'Период размещения должен быть от 1 до 24 месяцев.',
        ]);
    }

    private function validateMethod(string $method): void
    {
        if (!in_array($method, ['card', 'qr', 'invoice'], true)) throw ValidationException::withMessages([
            'method' => 'Неподдерживаемый способ оплаты.',
        ]);
    }
}
