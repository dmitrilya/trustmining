<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'yandex_auth' => [
        'id' => env('YANDEXAUTH_CLIENT_ID'),
        'secret' => env('YANDEXAUTH_CLIENT_SECRET'),
    ],

    'yandexgpt' => [
        'folder' => env('YANDEXGPT_FOLDER_ID'),
        'id' => env('YANDEXGPT_APP_ID'),
        'key' => env('YANDEXGPT_APP_KEY'),
    ],

    'tgbot' => [
        'id' => env('NOTIFICATION_BOT_ID'),
        'token' => env('NOTIFICATION_BOT_TOKEN'),
    ],

    'minerstat' => [
        'key1' => env('MINERSTAT_APP_KEY_1'),
        'key2' => env('MINERSTAT_APP_KEY_2'),
        'key3' => env('MINERSTAT_APP_KEY_3')
    ],

    'coinmarketcap' => [
        'key' => env('COINMARKETCAP_APP_KEY')
    ],

    'coingecko' => [
        'key' => env('COINGECKO_APP_KEY')
    ],

    'checko' => [
        'key' => env('CHECKO_API_KEY')
    ],

    'tinkoff' => [
        'account_number' => env('TINKOFF_ACCOUNT_NUMBER'),
        'terminal' => [
            'key' => env('TINKOFF_TERMINAL_KEY'),
            'password' => env('TINKOFF_TERMINAL_PASSWORD')
        ],
        'key' => env('TINKOFF_API_KEY'),
        'invoice_webhook_token' => env('TINKOFF_INVOICE_WEBHOOK_TOKEN'),
    ],

    'amocrm' => [
        'channel' => [
            'id' => env('AMOCRM_CHANNEL_ID'),
            'secret_key' => env('AMOCRM_CHANNEL_SECRET_KEY'),
            'bot_id' => env('AMOCRM_CHANNEL_BOT_ID'),
        ],
        'app' => [
            'id' => env('AMOCRM_APP_ID'),
            'secret_key' => env('AMOCRM_APP_SECRET_KEY'),
        ],
        'integration' => [
            'id' => env('AMOCRM_INTEGRATION_ID'),
            'secret_key' => env('AMOCRM_INTEGRATION_SECRET_KEY'),
            'token' => env('AMOCRM_INTEGRATION_TOKEN'),
        ]
    ]

];
