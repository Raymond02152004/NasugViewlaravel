<?php

return [

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Google for LOGIN (e.g., Socialite)
    |--------------------------------------------------------------------------
    */
    'google' => [
        'client_id'     => env('GOOGLE_LOGIN_CLIENT_ID'),
        'client_secret' => env('GOOGLE_LOGIN_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_LOGIN_REDIRECT_URI'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google FORMS API (separate OAuth client)
    |--------------------------------------------------------------------------
    */
   'google_forms' => [
    'client_id'     => env('GOOGLE_FORMS_CLIENT_ID'),
    'client_secret' => env('GOOGLE_FORMS_CLIENT_SECRET'),
    'redirect'      => env('GOOGLE_FORMS_REDIRECT_URI', rtrim(env('APP_URL'), '/').'/negosyo/forms/oauth/callback'),
],

    'facebook' => [
        'client_id'     => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect'      => env('FACEBOOK_REDIRECT_URI'),
    ],

];
