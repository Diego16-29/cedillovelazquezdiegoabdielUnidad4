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
        'url' => env('RESEND_API_URL', 'https://api.resend.com/emails'),
    ],

    'mailtrap' => [
        'token' => env('MAILTRAP_API_TOKEN'),
        'url' => env('MAILTRAP_API_URL', 'https://sandbox.api.mailtrap.io/api/send'),
        'inbox_id' => env('MAILTRAP_INBOX_ID'),
    ],

    'exchange_rate' => [
        'url' => env('EXCHANGE_RATE_API_URL', 'https://open.er-api.com/v6/latest/MXN'),
        'fallback_url' => env('EXCHANGE_RATE_FALLBACK_URL', 'https://api.frankfurter.dev/v1/latest'),
        'base_currency' => env('EXCHANGE_RATE_BASE_CURRENCY', 'MXN'),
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

];
