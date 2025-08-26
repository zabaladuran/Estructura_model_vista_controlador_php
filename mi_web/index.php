<?php
require_once 'config/config.php';
require_once 'controller/HomeController.php';
require_once 'controller/ContactController.php';

$controller = 'HomeController';
$action = 'index';

if (isset($_GET['controller'])) {
    $controller = $_GET['controller'] . 'Controller';
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
}

if (class_exists($controller) && method_exists($controller, $action)) {
    $controllerInstance = new $controller();
    call_user_func([$controllerInstance, $action]);
} else {
    // Handle 404 error
    http_response_code(404);
    echo "404 Not Found";
}
?>