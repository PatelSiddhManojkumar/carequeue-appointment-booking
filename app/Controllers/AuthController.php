<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;

class AuthController
{
    public function home(): void
    {
        $user = Auth::user();
        if ($user) {
            redirect($user['role'] === 'admin' ? '/admin/dashboard' : '/appointments/create');
        }

        View::render('auth/home', ['title' => 'Choose login']);
    }

    public function showCustomerLogin(): void
    {
        View::render('auth/login', ['title' => 'Customer Login', 'role' => 'customer', 'action' => '/login/customer']);
    }

    public function showAdminLogin(): void
    {
        View::render('auth/login', ['title' => 'Admin Login', 'role' => 'admin', 'action' => '/login/admin']);
    }

    public function loginCustomer(): void
    {
        $this->login('customer', '/appointments/create');
    }

    public function loginAdmin(): void
    {
        $this->login('admin', '/admin/dashboard');
    }

    public function logout(): void
    {
        Csrf::verify();
        Auth::logout();
        redirect('/');
    }

    private function login(string $role, string $redirectTo): void
    {
        Csrf::verify();
        $_SESSION['_old'] = ['email' => $_POST['email'] ?? ''];

        if (Auth::attempt($_POST['email'] ?? '', $_POST['password'] ?? '', $role)) {
            unset($_SESSION['_old']);
            redirect($redirectTo);
        }

        $_SESSION['_flash']['error'] = 'Invalid email, password, or role for this login page.';
        redirect($role === 'admin' ? '/login/admin' : '/login/customer');
    }
}
