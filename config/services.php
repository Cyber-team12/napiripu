<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
        'is_sanitized' => filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN),
        'is_3ds' => filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'biteship' => [
        'api_key' => env('BITESHIP_API_KEY'),
        'base_url' => rtrim((string) env('BITESHIP_BASE_URL', 'https://api.biteship.com/v1'), '/'),
        'webhook_header' => env('BITESHIP_WEBHOOK_HEADER', 'X-Biteship-Signature'),
        'webhook_secret' => env('BITESHIP_WEBHOOK_SECRET'),
        'shipper_name' => env('BITESHIP_SHIPPER_NAME', env('APP_NAME', 'NAPIRIPU Store')),
        'shipper_phone' => env('BITESHIP_SHIPPER_PHONE', '081234567890'),
        'shipper_email' => env('BITESHIP_SHIPPER_EMAIL', 'napiripu.store@gmail.com'),
        'origin_address' => env('BITESHIP_ORIGIN_ADDRESS', 'Jl. Jend. Sudirman No. 1, Jakarta Pusat, DKI Jakarta'),
        'origin_postal_code' => (int) env('BITESHIP_ORIGIN_POSTAL_CODE', 10220),
        'origin_area_id' => env('BITESHIP_ORIGIN_AREA_ID'),
        'default_couriers' => env('BITESHIP_COURIERS', 'jne,jnt,sicepat,anteraja,pos'),
    ],

];
