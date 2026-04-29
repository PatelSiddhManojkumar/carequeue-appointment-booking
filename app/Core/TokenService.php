<?php

namespace App\Core;

use App\Models\User;

class TokenService
{
    public static function issue(array $user): string
    {
        $now = time();
        $ttl = max(5, (int) config('security.jwt_ttl_minutes', 60));

        return self::encode([
            'iss' => config('security.jwt_issuer'),
            'sub' => (string) $user['id'],
            'role' => $user['role'],
            'name' => $user['name'],
            'iat' => $now,
            'exp' => $now + ($ttl * 60),
            'jti' => bin2hex(random_bytes(16)),
        ]);
    }

    public static function userFromBearer(): ?array
    {
        $token = Http::bearerToken();
        if (!$token) {
            return null;
        }

        $payload = self::decode($token);
        if (!$payload) {
            return null;
        }

        $user = User::find((int) $payload['sub']);
        if (!$user || $user['role'] !== ($payload['role'] ?? null)) {
            return null;
        }

        return [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    private static function encode(array $payload): string
    {
        $secret = self::secret();
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $segments = [
            self::base64UrlEncode((string) json_encode($header)),
            self::base64UrlEncode((string) json_encode($payload)),
        ];

        $signature = hash_hmac('sha256', implode('.', $segments), $secret, true);
        $segments[] = self::base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private static function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;
        $header = json_decode(self::base64UrlDecode($encodedHeader), true);
        $payload = json_decode(self::base64UrlDecode($encodedPayload), true);

        if (($header['alg'] ?? null) !== 'HS256' || !is_array($payload)) {
            return null;
        }

        $expected = self::base64UrlEncode(hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, self::secret(), true));
        if (!hash_equals($expected, $encodedSignature)) {
            return null;
        }

        if (($payload['iss'] ?? null) !== config('security.jwt_issuer') || (int) ($payload['exp'] ?? 0) < time()) {
            return null;
        }

        return $payload;
    }

    private static function secret(): string
    {
        $secret = (string) config('security.jwt_secret', '');
        if (strlen($secret) < 32 || $secret === 'change-this-to-a-64-character-random-production-secret') {
            Http::json(['error' => 'server_misconfigured', 'message' => 'JWT_SECRET must be a strong environment secret.'], 500);
        }

        return $secret;
    }

    private static function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $value): string
    {
        $padded = str_pad($value, strlen($value) + (4 - strlen($value) % 4) % 4, '=');
        return base64_decode(strtr($padded, '-_', '+/'), true) ?: '';
    }
}
