<?php

return [
    'mode' => env('PAYMENT_GATEWAY_MODE', 'sandbox'), // 'sandbox' or 'midtrans'
    'member_discount_rate' => (float) env('STORE_MEMBER_DISCOUNT_RATE', 10),
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],
    'store' => [
        'name' => 'Zahra Bursa Kerudung',
        'address' => 'Jalan Pramuka No. 9, Komplek Ruko IBC Blok B.9 dan B.36, Pakuwon, Kabupaten Garut, Jawa Barat 44117',
        'phone' => '0812-2345-6789',
        'whatsapp' => env('STORE_WHATSAPP', '081223456789'),
        'instagram' => '@zahrabursakerudung',
        'tiktok' => '@zahrabursakerudung.garut',
        'hours' => 'Senin – Minggu, 08.00 – 20.00 WIB',
    ],
];

