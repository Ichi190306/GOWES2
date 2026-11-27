<?php

return [
    'developer' => 'Ichi',
    'system_signature' => 'ICHI-GOWES-SYSTEM-2026',
    'booking_timezone' => 'Asia/Jakarta',
    'booking_hold_minutes' => 15,
    'payment_instructions' => env('GOWES_PAYMENT_INSTRUCTIONS'),
    'qris_image_path' => env('GOWES_QRIS_IMAGE', 'images/payment/qris-gowes.png'),
];
