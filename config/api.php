<?php

return [
    'jwt_secret' => env('JWT_SECRET', env('APP_KEY')),
    'jwt_ttl' => (int) env('JWT_TTL', 60 * 24),
];
