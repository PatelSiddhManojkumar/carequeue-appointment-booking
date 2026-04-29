<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function attempt(string $email, string $password, string $role): bool
    {
        $user = User::findByEmail($email);

        if (!$user || $user['role'] !== $role || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        return true;
    }

    public static function user(): ?array
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }

        return [
            'id' => (int) $_SESSION['user_id'],
            'role' => $_SESSION['role'],
            'name' => $_SESSION['name'],
        ];
    }

    public static function requireRole(string $role): void
    {
        if (($_SESSION['role'] ?? null) !== $role) {
            redirect($role === 'admin' ? '/login/admin' : '/login/customer');
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
