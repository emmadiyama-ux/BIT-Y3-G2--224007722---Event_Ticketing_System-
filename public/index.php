<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/src/Support/Auth.php';
require_once dirname(__DIR__) . '/src/Support/Csrf.php';
require_once dirname(__DIR__) . '/src/Support/View.php';
require_once dirname(__DIR__) . '/src/Support/Database.php';

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    }
});

$route = $_GET['r'] ?? 'home';
if (!is_string($route)) {
    $route = '';
}

set_exception_handler(static function (\Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    $failedRoute = $_GET['r'] ?? '';
    if (is_string($failedRoute) && str_starts_with($failedRoute, 'api/')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'The request could not be completed.']);
        return;
    }
    require dirname(__DIR__) . '/src/Views/errors/500.php';
});

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

App\Support\Auth::start();
App\Support\Auth::refresh();

$routes = [
    'home' => [\App\Controllers\EventController::class, 'index'],
    'events' => [\App\Controllers\EventController::class, 'index'],
    'event' => [\App\Controllers\EventController::class, 'show'],
    'event/create' => [\App\Controllers\EventController::class, 'create'],
    'event/store' => [\App\Controllers\EventController::class, 'store'],
    'event/edit' => [\App\Controllers\EventController::class, 'edit'],
    'event/update' => [\App\Controllers\EventController::class, 'update'],
    'event/delete' => [\App\Controllers\EventController::class, 'delete'],
    'register' => [\App\Controllers\AuthController::class, 'register'],
    'login' => [\App\Controllers\AuthController::class, 'login'],
    'logout' => [\App\Controllers\AuthController::class, 'logout'],
    'dashboard' => [\App\Controllers\DashboardController::class, 'index'],
    'purchase' => [\App\Controllers\TicketController::class, 'purchase'],
    'tickets' => [\App\Controllers\TicketController::class, 'index'],
    'ticket/checkin' => [\App\Controllers\TicketController::class, 'checkin'],
    'api/events/search' => [\App\Controllers\ApiController::class, 'eventSearch'],
    'ticket-prices' => [\App\Controllers\TicketPriceController::class, 'index'],
    'ticket-prices/edit' => [\App\Controllers\TicketPriceController::class, 'edit'],
    'ticket-prices/update' => [\App\Controllers\TicketPriceController::class, 'update'],
    'users' => [\App\Controllers\UserController::class, 'index'],
    'user/create' => [\App\Controllers\UserController::class, 'create'],
    'user/store' => [\App\Controllers\UserController::class, 'store'],
    'user/edit' => [\App\Controllers\UserController::class, 'edit'],
    'user/update' => [\App\Controllers\UserController::class, 'update'],
    'user/delete' => [\App\Controllers\UserController::class, 'delete'],
    'user/verify' => [\App\Controllers\UserController::class, 'verifyAttendee'],
];

if (!isset($routes[$route])) {
    http_response_code(404);
    require dirname(__DIR__) . '/src/Views/errors/404.php';
    exit;
}

[$controllerClass, $action] = $routes[$route];
$controller = new $controllerClass();
$controller->$action();
