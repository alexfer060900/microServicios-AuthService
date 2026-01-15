<?php

return [
    'secret' => env('JWT_SECRET', 'secret'),
    'algorithm' => env('JWT_ALGORITHM', 'HS256'),
    'expires_in' => env('JWT_EXPIRES_IN', 3600),
    'refresh_ttl' => env('JWT_REFRESH_TTL', 20160),
    'auth_header_prefix' => 'Bearer',
];