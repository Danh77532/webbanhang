<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$url = isset($_GET['url']) ? $_GET['url'] : '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$params = explode('/', $url);

$controllerName = isset($params[0]) && !empty($params[0]) ? ucfirst($params[0]) . 'Controller' : 'ProductController';
$action = isset($params[1]) && !empty($params[1]) ? $params[1] : 'index';
$id = isset($params[2]) ? $params[2] : null;

if ($action === 'list') {
    $action = 'index';
}

$controllerFile = "app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $action)) {
        if ($id !== null) {
            $controller->$action($id);
        } else {
            $controller->$action();
        }
    } else {
        echo "404 - Không tìm thấy hành động: " . htmlspecialchars($action);
    }
} else {
    echo "404 - Không tìm thấy Controller: " . htmlspecialchars($controllerName);
}