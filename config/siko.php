<?php

return [
    'admin' => ['name' => env('SICO_ADMIN_NAME', 'Administrator Mie Siko'), 'email' => env('SICO_ADMIN_EMAIL'), 'password' => env('SICO_ADMIN_PASSWORD')],
    'cashier' => ['name' => env('SICO_CASHIER_NAME', 'Kasir Mie Siko'), 'email' => env('SICO_CASHIER_EMAIL'), 'password' => env('SICO_CASHIER_PASSWORD')],
    'qris' => ['static_payload' => env('SICO_QRIS_STATIC_PAYLOAD')],
];
