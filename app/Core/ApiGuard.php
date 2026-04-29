<?php

namespace App\Core;

class ApiGuard
{
    public static function public(): ?array
    {
        Cors::enforce();
        RateLimiter::enforceApi();
        return null;
    }

    public static function auth(array $roles = []): array
    {
        Cors::enforce();

        $user = TokenService::userFromBearer();
        if (!$user) {
            RateLimiter::enforceApi();
            Http::json(['error' => 'unauthenticated', 'message' => 'A valid bearer token is required.'], 401);
        }

        RateLimiter::enforceApi($user);

        if ($roles && !in_array($user['role'], $roles, true)) {
            Http::json(['error' => 'forbidden', 'message' => 'Your role cannot access this resource.'], 403);
        }

        return $user;
    }
}
