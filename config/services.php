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

    /*
     * Pictures are uploaded here rather than to the server's own disk: no
     * symlink, no web-root arrangement, nothing to get wrong on shared
     * hosting. Leave these blank and the app falls back to local storage.
     */
    'cloudinary' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'key' => env('CLOUDINARY_API_KEY'),
        'secret' => env('CLOUDINARY_API_SECRET'),
        'folder' => env('CLOUDINARY_FOLDER', 'khandani-legacy'),
    ],


    /*
     * Selfcare site (selfcare.khandanilegacy.com) checks family-tree logins with this secret.
     */
    'selfcare' => [
        'secret' => env('SELFCARE_SHARED_SECRET'),
    ],

    /*
     * Hisab (finance.khandanilegacy.com) trusts this site's login: a signed token in the
     * kl_auth cookie. The secret must match AUTH_JWT_SECRET in Hisab's .env (32+ characters).
     */
    'hisab' => [
        'secret' => env('HISAB_JWT_SECRET'),
        'url' => env('HISAB_URL', 'https://finance.khandanilegacy.com'),
        'cookie_domain' => env('HISAB_COOKIE_DOMAIN', '.khandanilegacy.com'),
    ],
];
