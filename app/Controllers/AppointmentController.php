<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Core\View;
use App\Models\Appointment;

class AppointmentController
{
    public function create(): void
    {
        Auth::requireRole('customer');
        View::render('appointments/create', ['title' => 'Request Appointment', 'errors' => $_SESSION['_errors'] ?? []]);
        unset($_SESSION['_errors'], $_SESSION['_old']);
    }

    public function store(): void
    {
        Auth::requireRole('customer');
        Csrf::verify();

        $errors = Validator::appointment($_POST);
        if ($errors) {
            $_SESSION['_errors'] = $errors;
            $_SESSION['_old'] = $_POST;
            redirect('/appointments/create');
        }

        Appointment::create(array_merge($_POST, [
            'user_id' => Auth::user()['id'],
        ]));

        $_SESSION['_flash']['success'] = 'Appointment request submitted. Track its progress below.';
        redirect('/appointments/mine');
    }

    public function mine(): void
    {
        Auth::requireRole('customer');
        View::render('appointments/mine', [
            'title' => 'My Appointments',
            'appointments' => Appointment::forUser(Auth::user()['id']),
        ]);
    }
}
