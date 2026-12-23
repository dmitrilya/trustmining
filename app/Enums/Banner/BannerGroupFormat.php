<?php

namespace App\Enums\Banner;

enum BannerGroupFormat: string
{
    case LARGE_DESKTOP = 'large_desktop';
    case LARGE_TABLET = 'large_tablet';
    case LARGE_MOBILE = 'large_mobile';
    case MEDIUM = 'medium';
    case SMALL = 'small';

    public function groupId(): int
    {
        return match ($this) {
            self::LARGE_DESKTOP,
            self::LARGE_TABLET,
            self::LARGE_MOBILE => 1,

            self::MEDIUM => 2,

            self::SMALL => 3,
        };
    }

    public function minScreenWidth(): int
    {
        return match ($this) {
            self::LARGE_DESKTOP => 841,
            self::LARGE_TABLET => 481,
            self::LARGE_MOBILE,
            self::MEDIUM,
            self::SMALL => 0,
        };
    }

    public function aspectWidth(): int
    {
        return match ($this) {
            self::LARGE_DESKTOP => 11,
            self::LARGE_TABLET => 8,
            self::LARGE_MOBILE => 5,
            self::MEDIUM => 2,
            self::SMALL => 3,
        };
    }

    public function aspectHeight(): int
    {
        return match ($this) {
            self::SMALL => 2,
            default => 1,
        };
    }

    public function toArray(): array
    {
        return [
            'id' => $this->value,
            'value' => $this->value,
            'group_id' => $this->groupId(),
            'min_screen_width' => $this->minScreenWidth(),
            'aspect_width' => $this->aspectWidth(),
            'aspect_height' => $this->aspectHeight(),
        ];
    }

    public static function forGroup(int $groupId): array
    {
        $filtered = array_filter(
            self::cases(),
            fn(self $format) => $format->groupId() === $groupId
        );

        return array_values(array_map(
            fn(self $format) => $format->toArray(),
            $filtered
        ));
    }
}
