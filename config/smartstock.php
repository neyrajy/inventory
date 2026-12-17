<?php

return [
    'currency' => env('SMARTSTOCK_CURRENCY', 'TZS'),
    'allow_negative_stock' => env('SMARTSTOCK_ALLOW_NEGATIVE_STOCK', false),
    'route_prefix' => env('SMARTSTOCK_ROUTE_PREFIX', 'smartstock'),
    'middleware' => ['web'],
];
