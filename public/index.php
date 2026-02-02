<?php


session_start();

try {
    require_once __DIR__ . '/../config/db.php';
    require_once __DIR__ . '/../core/Controller.php';
    require_once __DIR__ . '/../core/Model.php';

    $url = $_GET['url'] ?? 'auth/login';
    $url = trim($url, '/');
    $parts = explode('/', $url);

    $controller = ucfirst($parts[0] ?? 'auth') . 'Controller';
    $method = $parts[1] ?? 'login';

    $publicRoutes = [
        'auth/login','auth/register','auth/doLogin','auth/doRegister','auth/logout',
        'booking/ajaxAvailability','vehicle/ajaxAutocomplete'
    ];

    $routeKey = strtolower(($parts[0] ?? '') . '/' . ($parts[1] ?? 'login'));

    if (empty($_SESSION['user_id']) && !in_array($routeKey, $publicRoutes, true)) {
        header("Location: index.php?url=auth/login");
        exit;
    }

    if (!empty($_SESSION['user_id']) && in_array($routeKey, ['auth/login','auth/register'], true)) {
        header("Location: index.php?url=home/index");
        exit;
    }

    $file = __DIR__ . '/../app/controllers/' . $controller . '.php';
    if (!file_exists($file)) {
        throw new Exception("Controller file not found: " . $file);
    }
    require_once $file;

    if (!class_exists($controller)) {
        throw new Exception("Controller class not found: " . $controller);
    }

    $obj = new $controller();
    if (!method_exists($obj, $method)) {
        throw new Exception("Method not found: " . $controller . "::$method()");
    }

    $obj->$method();

} catch (Throwable $e) {
    http_response_code(500);
    echo "<pre style='white-space:pre-wrap'>";
    echo "HTTP 500 - PHP Error:\n\n";
    echo $e->getMessage() . "\n\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
    echo "</pre>";
}
