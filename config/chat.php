<?php

return [
    'user_model' => env('CHAT_USER_MODEL', '\\App\\Models\\User'),
    'middleware' => [
        'api',
        'auth:sanctum',
    ],
];


