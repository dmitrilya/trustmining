<?php

namespace App\Enums\Banner;

enum Layout: string
{
    case HOME = 'home';
    case CALCULATOR = 'calculator';
    case METRICS = 'metrics';
    case INSIGHT = 'insight';
    case FORUM = 'forum';

    public function name(): string
    {
        return match ($this) {
            self::HOME => 'Home layout',
            self::CALCULATOR => 'Calculator layout',
            self::METRICS => 'Metrics layout',
            self::INSIGHT => 'Insight layout',
            self::FORUM => 'Forum layout',
        };
    }

    public function description(): string
    {
        return match (app()->getLocale()) {
            'ru' => match ($this) {
                self::HOME => 'Показы баннеров в боковых колонках на главной и большинстве страниц TrustMining.',
                self::CALCULATOR => 'Размещение баннеров в правой колонке калькулятора майнинга.',
                self::METRICS => 'Размещение баннеров в правой колонке страниц статистики монет и характеристик оборудования.',
                self::INSIGHT => 'Баннеры в боковых колонках статей, публикаций и других страниц медиа-платформы.',
                self::FORUM => 'Баннеры в боковых колонках и по центру на всех страницах форума.',
            },
            default => match ($this) {
                self::HOME => 'Display banners in the side columns on the homepage and most TrustMining pages.',
                self::CALCULATOR => 'Display banners in the right column of the mining calculator.',
                self::METRICS => 'Display banners in the right column of coin statistics and equipment specifications pages.',
                self::INSIGHT => 'Display banners in the side columns of articles, posts, and other media platform pages.',
                self::FORUM => 'Display banners in the side columns and center column on all forum pages.',
            },
        };
    }
}