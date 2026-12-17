<?php

/*
| ShipBest merchant API
|
| Official endpoint paths are not stored in this project and must not be guessed.
| When the merchant shares documentation, set the full URL for each operation.
| Until those values exist, ShipBestService reports the missing configuration
| and does not call the network.
*/

return [
    'base_url' => env('SHIPBEST_BASE_URL'),
    'api_key' => env('SHIPBEST_API_KEY'),
    'api_secret' => env('SHIPBEST_API_SECRET'),
    'webhook_secret' => env('SHIPBEST_WEBHOOK_SECRET'),
    'pickup_location' => env('SHIPBEST_PICKUP_LOCATION'),
    'endpoints' => [
        'serviceability' => env('SHIPBEST_ENDPOINT_SERVICEABILITY'),
        'rates' => env('SHIPBEST_ENDPOINT_RATES'),
        'eta' => env('SHIPBEST_ENDPOINT_ETA'),
        'couriers' => env('SHIPBEST_ENDPOINT_COURIERS'),
        'create_shipment' => env('SHIPBEST_ENDPOINT_CREATE_SHIPMENT'),
        'label' => env('SHIPBEST_ENDPOINT_LABEL'),
        'pickup' => env('SHIPBEST_ENDPOINT_PICKUP'),
        'track' => env('SHIPBEST_ENDPOINT_TRACK'),
        'cancel' => env('SHIPBEST_ENDPOINT_CANCEL'),
        'create_return' => env('SHIPBEST_ENDPOINT_CREATE_RETURN'),
    ],
];
