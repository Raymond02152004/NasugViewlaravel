<?php

return [

    'default' => env('FILESYSTEM_DISK', 'public'),   // ← gawing 'public' by default

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),          // di na kailangan 'app/private' kung di mo gamit
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            // kung ayaw mo na ng symlink, okay na ito:
            'root' => public_path('storage'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        // s3 config mo…
    ],

    'links' => [
        // walang laman okay lang, kasi direct na sa public/storage ka nagsusulat
    ],

];

