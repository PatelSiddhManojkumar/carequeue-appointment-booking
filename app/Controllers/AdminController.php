<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Models\Appointment;

class AdminController
{
    public function dashboard(): void
    {
        Auth::requireRole('admin');
        View::render('admin/dashboard', ['title' => 'Admin Dashboard', 'counts' => Appointment::dashboardCounts()]);
    }

    public function index(): void
    {
        Auth::requireRole('admin');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $filters = ['q' => $_GET['q'] ?? '', 'status' => $_GET['status'] ?? ''];
        $result = Appointment::search($filters, $page);

        View::render('admin/index', [
            'title' => 'Appointments',
            'appointments' => $result['rows'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'page' => $page,
            'filters' => $filters,
            'statuses' => Appointment::STATUSES,
        ]);
    }

    public function show(): void
    {
        Auth::requireRole('admin');
        $appointment = Appointment::find((int) ($_GET['id'] ?? 0));

        if (!$appointment) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Appointment not found']);
            return;
        }

        View::render('admin/show', [
            'title' => 'Appointment Detail',
            'appointment' => $appointment,
            'statuses' => Appointment::STATUSES,
        ]);
    }

    public function update(): void
    {
        Auth::requireRole('admin');
        Csrf::verify();

        if (!in_array($_POST['status'] ?? '', Appointment::STATUSES, true)) {
            $_SESSION['_flash']['error'] = 'Please choose a valid appointment status.';
            redirect('/admin/appointments/show?id=' . (int) $_POST['id']);
        }

        Appointment::updateAdminDecision((int) $_POST['id'], $_POST);
        $_SESSION['_flash']['success'] = 'Appointment decision updated.';
        redirect('/admin/appointments/show?id=' . (int) $_POST['id']);
    }

    public function export(): void
    {
        Auth::requireRole('admin');
        $rows = Appointment::exportRows(['q' => $_GET['q'] ?? '', 'status' => $_GET['status'] ?? '']);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="carequeue-appointments.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Customer', 'Email', 'Phone', 'Preferred Time', 'Status', 'Suggested Time', 'Reason', 'Admin Note', 'Created']);
        foreach ($rows as $row) {
            fputcsv($out, [
                $row['id'],
                $row['name'],
                $row['email'],
                $row['phone'],
                $row['preferred_datetime'],
                $row['status'],
                $row['suggested_datetime'],
                $row['reason'],
                $row['admin_note'],
                $row['created_at'],
            ]);
        }
        fclose($out);
    }
}
