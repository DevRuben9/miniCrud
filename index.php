<?php
spl_autoload_register(function($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) require $file;
});

define('BASE_URL', 'http://localhost/miniCrud2/Views/resource/');
use Controllers\UsuarioController;

$controller = new UsuarioController();
$action = $_GET['action'] ?? 'index';

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Acción no encontrada.";
}