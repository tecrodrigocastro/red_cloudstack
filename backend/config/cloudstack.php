<?php

declare(strict_types=1);

return [
    'api_url' => env('CLOUDSTACK_API_URL', 'http://localhost:8080/client/api'),
    'api_key' => env('CLOUDSTACK_API_KEY'),
    'secret_key' => env('CLOUDSTACK_SECRET_KEY'),

    'rate_limit_write' => (int) env('RATE_LIMIT_CLOUDSTACK_WRITE', 20),
];
