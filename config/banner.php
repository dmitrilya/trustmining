<?php

return [
    'templates' => [
        'home' => [
            'name' => 'Home layout',
            'description' => 'Показы баннеров в боковых колонках на главной и большинстве страниц TrustMining.',
            'breakpoint' => 1024,
            'columns' => ['left', 'content', 'right'],
        ],

        'calculator' => [
            'name' => 'Calculator layout',
            'description' => 'Размещение баннеров в правой колонке калькулятора майнинга.',
            'breakpoint' => 1280,
            'columns' => ['content', 'right'],
        ],

        'metrics' => [
            'name' => 'Metrics layout',
            'description' => 'Размещение баннеров в правой колонке страниц статистики монет и характеристик оборудования.',
            'breakpoint' => 1024,
            'columns' => ['content', 'right'],
        ],

        'insight' => [
            'name' => 'Insight layout',
            'description' => 'Баннеры в боковых колонках статей, публикаций и других страниц медиа-платформы.',
            'breakpoint' => 1024,
            'columns' => ['left', 'content', 'right'],
        ],
    ],

    'screens' => [
        'mobile' => 430,
        'tablet' => 768,
        'desktop' => 1440,
    ],
];
