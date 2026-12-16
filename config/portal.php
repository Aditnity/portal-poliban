<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'media' => [
        'disk' => env('PORTAL_MEDIA_DISK', 'public'),
        'directory' => env('PORTAL_MEDIA_DIRECTORY', 'portal'),
    ],
];
