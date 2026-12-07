<?php

return [
    // Flat shipping fee (IDR) and the threshold for free shipping.
    'shipping_fee' => (int) env('SHOP_SHIPPING_FEE', 25000),
    'free_shipping_threshold' => (int) env('SHOP_FREE_SHIPPING_THRESHOLD', 1500000),

    // Maximum quantity of one product per order (protects demo stock).
    'max_quantity_per_item' => 10,
];
