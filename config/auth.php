<?php

return [
    'defaults' => [
        'guard' => 'buyer',
        'passwords' => 'buyers',
    ],

    'guards' => [
        'buyer' => [
            'driver' => 'session',
            'provider' => 'buyers',
        ],
    ],

    'providers' => [
        'buyers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Buyer::class,
        ],
    ],

    'passwords' => [
        'buyers' => [
            'provider' => 'buyers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];