<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
        ],

        // Uploaded media. Served at /media/... to mirror the old Django MEDIA_URL.
        'public' => [
            'driver' => 'local',
            'root' => public_path('media'),
            'url' => env('APP_URL').'/media',
            'visibility' => 'public',
            'throw' => false,
        ],
    ],

    'links' => [],
];
