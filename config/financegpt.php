<?php
return [
    'api_key' => env('FINANCEGPT_API_KEY'),
    'base_url' => env('FINANCEGPT_API_BASE_URL', 'https://financegpt.dev/api/v2'),
    'timeout' => (int) env('FINANCEGPT_API_TIMEOUT', 30),
    'max_retries' => (int) env('FINANCEGPT_API_MAX_RETRIES', 2),
    'webhook_secret' => env('FINANCEGPT_WEBHOOK_SECRET'),
];
