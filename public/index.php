<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require dirname(__DIR__) . '/app/Support/helpers.php';

use App\Controllers\AdminController;
use App\Controllers\ApiController;
use App\Controllers\AppointmentController;
use App\Controllers\AuthController;
use App\Core\Cors;
use App\Core\Router;

$router = new Router();
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api') && ($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    Cors::enforce();
    http_response_code(204);
    exit;
}

$router->get('/', [AuthController::class, 'home']);
$router->get('/login/customer', [AuthController::class, 'showCustomerLogin']);
$router->post('/login/customer', [AuthController::class, 'loginCustomer']);
$router->get('/login/admin', [AuthController::class, 'showAdminLogin']);
$router->post('/login/admin', [AuthController::class, 'loginAdmin']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/appointments/create', [AppointmentController::class, 'create']);
$router->post('/appointments', [AppointmentController::class, 'store']);
$router->get('/appointments/mine', [AppointmentController::class, 'mine']);

$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/appointments', [AdminController::class, 'index']);
$router->get('/admin/appointments/export', [AdminController::class, 'export']);
$router->get('/admin/appointments/show', [AdminController::class, 'show']);
$router->post('/admin/appointments/update', [AdminController::class, 'update']);

$router->post('/api/login', [ApiController::class, 'login']);
$router->get('/api/me', [ApiController::class, 'me']);
$router->post('/api/appointments', [ApiController::class, 'createAppointment']);
$router->get('/api/appointments/mine', [ApiController::class, 'myAppointments']);
$router->get('/api/admin/appointments', [ApiController::class, 'adminAppointments']);
$router->get('/api/admin/appointments/show', [ApiController::class, 'adminAppointment']);
$router->post('/api/admin/appointments/update', [ApiController::class, 'updateAppointment']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
