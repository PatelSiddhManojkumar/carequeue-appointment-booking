<?php

namespace App\Controllers;

use App\Core\ApiGuard;
use App\Core\Cors;
use App\Core\Http;
use App\Core\RateLimiter;
use App\Core\TokenService;
use App\Core\Validator;
use App\Models\Appointment;
use App\Models\User;

class ApiController
{
    public function login(): void
    {
        Cors::enforce();
        RateLimiter::enforce(
            'api:login',
            (int) config('security.login_rate_limit_requests', 10),
            (int) config('security.rate_limit_window_seconds', 60)
        );

        $input = Http::input();
        $role = $input['role'] ?? '';

        if (!in_array($role, ['admin', 'customer'], true)) {
            Http::json(['error' => 'validation_failed', 'message' => 'Role must be admin or customer.'], 422);
        }

        $user = User::verifyCredentials($input['email'] ?? '', $input['password'] ?? '', $role);
        if (!$user) {
            Http::json(['error' => 'invalid_credentials', 'message' => 'Email, password, or role is incorrect.'], 401);
        }

        Http::json([
            'token_type' => 'Bearer',
            'expires_in' => (int) config('security.jwt_ttl_minutes', 60) * 60,
            'access_token' => TokenService::issue($user),
            'user' => self::publicUser($user),
        ]);
    }

    public function me(): void
    {
        $user = ApiGuard::auth(['admin', 'customer']);
        Http::json(['user' => $user]);
    }

    public function createAppointment(): void
    {
        $user = ApiGuard::auth(['customer']);
        $input = Http::input();
        $errors = Validator::appointment($input);

        if ($errors) {
            Http::json(['error' => 'validation_failed', 'fields' => $errors], 422);
        }

        $id = Appointment::create(array_merge($input, ['user_id' => $user['id']]));
        Http::json(['message' => 'Appointment request submitted.', 'appointment' => Appointment::findForUser($id, $user['id'])], 201);
    }

    public function myAppointments(): void
    {
        $user = ApiGuard::auth(['customer']);
        Http::json(['appointments' => Appointment::forUser($user['id'])]);
    }

    public function adminAppointments(): void
    {
        ApiGuard::auth(['admin']);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $filters = ['q' => $_GET['q'] ?? '', 'status' => $_GET['status'] ?? ''];
        $result = Appointment::search($filters, $page);

        Http::json([
            'data' => $result['rows'],
            'meta' => [
                'total' => $result['total'],
                'page' => $page,
                'pages' => $result['pages'],
            ],
        ]);
    }

    public function adminAppointment(): void
    {
        ApiGuard::auth(['admin']);
        $appointment = Appointment::find((int) ($_GET['id'] ?? 0));
        if (!$appointment) {
            Http::json(['error' => 'not_found', 'message' => 'Appointment not found.'], 404);
        }

        Http::json(['appointment' => $appointment]);
    }

    public function updateAppointment(): void
    {
        ApiGuard::auth(['admin']);
        $input = Http::input();
        $id = (int) ($input['id'] ?? 0);

        if (!Appointment::find($id)) {
            Http::json(['error' => 'not_found', 'message' => 'Appointment not found.'], 404);
        }

        if (!in_array($input['status'] ?? '', Appointment::STATUSES, true)) {
            Http::json(['error' => 'validation_failed', 'message' => 'Status is invalid.'], 422);
        }

        Appointment::updateAdminDecision($id, $input);
        Http::json(['message' => 'Appointment decision updated.', 'appointment' => Appointment::find($id)]);
    }

    private static function publicUser(array $user): array
    {
        return [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }
}
