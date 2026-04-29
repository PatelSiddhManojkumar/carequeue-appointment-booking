<?php

namespace App\Core;

class RateLimiter
{
    public static function enforce(string $scope, ?int $maxRequests = null, ?int $windowSeconds = null, ?int $userId = null): void
    {
        $limit = max(1, $maxRequests ?? (int) config('security.rate_limit_requests', 100));
        $window = max(1, $windowSeconds ?? (int) config('security.rate_limit_window_seconds', 60));
        $identity = $userId ? 'user:' . $userId : 'ip:' . Http::clientIp();
        $rateKey = hash('sha256', $scope . '|' . $identity);
        $now = time();

        try {
            $pdo = Database::connection();
            self::cleanup($now);
            $pdo->beginTransaction();

            $statement = $pdo->prepare('SELECT requests, window_start, expires_at FROM rate_limits WHERE rate_key = :rate_key FOR UPDATE');
            $statement->execute(['rate_key' => $rateKey]);
            $record = $statement->fetch();

            if (!$record || (int) $record['expires_at'] <= $now) {
                $requests = 1;
                $reset = $now + $window;
                $upsert = $pdo->prepare('REPLACE INTO rate_limits (rate_key, requests, window_start, expires_at) VALUES (:rate_key, 1, :window_start, :expires_at)');
                $upsert->execute(['rate_key' => $rateKey, 'window_start' => $now, 'expires_at' => $reset]);
            } else {
                $requests = (int) $record['requests'] + 1;
                $reset = (int) $record['expires_at'];
                $update = $pdo->prepare('UPDATE rate_limits SET requests = :requests WHERE rate_key = :rate_key');
                $update->execute(['rate_key' => $rateKey, 'requests' => $requests]);
            }

            $pdo->commit();
        } catch (\Throwable $exception) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Rate limiter failed closed: ' . $exception->getMessage());
            Http::json(['error' => 'rate_limiter_unavailable', 'message' => 'Request protection is temporarily unavailable.'], 503);
        }

        $remaining = max(0, $limit - $requests);
        $headers = self::headers($limit, $remaining, $reset);

        foreach ($headers as $name => $value) {
            header($name . ': ' . $value);
        }

        if ($requests > $limit) {
            Http::json([
                'error' => 'too_many_requests',
                'message' => 'Rate limit exceeded. Retry after the reset time.',
            ], 429, $headers + ['Retry-After' => (string) max(1, $reset - $now)]);
        }
    }

    public static function enforceApi(?array $user = null): void
    {
        self::enforce('api:ip', null, null);

        if ($user) {
            self::enforce('api:user', null, null, (int) $user['id']);
        }
    }

    private static function headers(int $limit, int $remaining, int $reset): array
    {
        return [
            'X-RateLimit-Limit' => (string) $limit,
            'X-RateLimit-Remaining' => (string) $remaining,
            'X-RateLimit-Reset' => (string) $reset,
        ];
    }

    private static function cleanup(int $now): void
    {
        if (random_int(1, 100) !== 1) {
            return;
        }

        Database::connection()->prepare('DELETE FROM rate_limits WHERE expires_at < :now')->execute(['now' => $now]);
    }
}
