<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// معالجة صفحات الأخطاء مباشرة
if ($page === 'errors') {
    $errorCode = ($action === '403') ? '403' : '404';
    http_response_code((int)$errorCode);
    require_once __DIR__ . "/views/errors/{$errorCode}.php";
    exit;
}

// مصفوفة التوجيه الصريحة (الحل الأمثل)
$routes = [
    'dashboard'       => 'DashboardController',
    'auth'            => 'AuthController',
    'users'           => 'UserController',
    'doctors'         => 'DoctorController',
    'specializations' => 'SpecializationController', // تم إصلاح الاسم
    'appointments'    => 'AppointmentController',
    'prescriptions'   => 'PrescriptionController',
    'reports'         => 'ReportController'
];

if (array_key_exists($page, $routes)) {
    $controllerName = $routes[$page];
    $controllerPath = __DIR__ . '/controllers/' . $controllerName . '.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $action)) {
                $controller->$action();
                exit;
            }
        }
    }
}

http_response_code(404);
require_once __DIR__ . '/views/errors/404.php';