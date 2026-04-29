<?php

namespace App\Core;

class Cors
{
    public static function enforce(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if ($origin === '') {
            return;
        }

        $allowedOrigins = config('security.cors_allowed_origins', []);
        if (!in_array($origin, $allowedOrigins, true)) {
            Http::json(['error' => 'cors_origin_denied', 'message' => 'Origin is not trusted by this API.'], 403);
        }

        header('Vary: Origin');
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Methods: ' . implode(', ', config('security.cors_allowed_methods')));
        header('Access-Control-Allow-Headers: ' . implode(', ', config('security.cors_allowed_headers')));

        if (config('security.cors_allow_credentials')) {
            header('Access-Control-Allow-Credentials: true');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }
}
