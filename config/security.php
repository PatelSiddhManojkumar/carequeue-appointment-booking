<?php

return [
    'jwt_secret' => env('JWT_SECRET', ''),
    'jwt_issuer' => env('JWT_ISSUER', 'carequeue-api'),
    'jwt_ttl_minutes' => (int) env('JWT_TTL_MINUTES', 60),
    'rate_limit_requests' => (int) env('RATE_LIMIT_REQUESTS', 100),
    'rate_limit_window_seconds' => (int) env('RATE_LIMIT_WINDOW_SECONDS', 60),
    'login_rate_limit_requests' => (int) env('LOGIN_RATE_LIMIT_REQUESTS', 10),
    'trusted_proxies' => array_filter(array_map('trim', explode(',', env('TRUSTED_PROXIES', '')))),
    'cors_allowed_origins' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000,http://localhost:5173')))),
    'cors_allowed_methods' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,PATCH,DELETE,OPTIONS')))),
    'cors_allowed_headers' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_HEADERS', 'Authorization,Content-Type,Accept,X-Requested-With')))),
    'cors_allow_credentials' => filter_var(env('CORS_ALLOW_CREDENTIALS', 'true'), FILTER_VALIDATE_BOOLEAN),
];
