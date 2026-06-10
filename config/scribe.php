<?php
// config/scribe.php — paste ke dalam file config/scribe.php setelah publish

return [
    'theme' => 'default',
    'title' => 'Mini E-Commerce API - UAS WSA',
    'description' => 'RESTful API untuk aplikasi toko online sederhana. Dibangun dengan Laravel + Sanctum.',
    'base_url' => env('APP_URL', 'http://localhost:8000'),

    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains'  => ['*'],
            ],
            'include' => [],
            'exclude' => [],
        ],
    ],

    'auth' => [
        'enabled'     => true,
        'default'     => true,
        'in'          => 'bearer',
        'name'        => 'Authorization',
        'use_value'   => env('SCRIBE_AUTH_KEY', ''),
        'placeholder' => '{YOUR_AUTH_KEY}',
        'extra_info'  => 'Dapatkan token dengan melakukan **Login** terlebih dahulu di endpoint `/api/auth/login`.',
    ],

    'intro_text' => <<<INTRO
Selamat datang di dokumentasi API Mini E-Commerce (UAS WSA).

## Cara Menggunakan
1. Lakukan **Register** atau **Login** untuk mendapatkan token.
2. Masukkan token di header: `Authorization: Bearer {token}`
3. Akses semua endpoint yang tersedia.

## Akun Demo
- Email: `admin@toko.com`
- Password: `password`
INTRO,

    'type'   => 'static',
    'static' => ['output_path' => 'public/docs'],

    'postman' => ['enabled' => true, 'overrides' => []],
    'openapi' => ['enabled' => true, 'overrides' => []],

    'examples' => [
        'faker_seed'     => 1234,
        'models_source'  => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],
];
