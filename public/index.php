<?php
// Incluye archivos de configuración y clases base
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/View.php';

// Inicia la sesión
session_start();

// Obtiene la URL solicitada
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);

// Determina el controlador y método por defecto según sesión
if ($url === '' || $url === '/') {
    if (isset($_SESSION['user_id'])) {
        $controllerName = 'DashboardController';
        $method = 'index';
    } else {
        $controllerName = 'AuthController';
        $method = 'login';
    }
} else {
    // Construye el nombre del controlador y método desde la URL
    $controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'DashboardController';
    $method = isset($urlParts[1]) ? $urlParts[1] : 'index';
}

// Parámetros adicionales de la URL
$params = array_slice($urlParts, 2);

// Ruta del archivo del controlador
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    if (method_exists($controller, $method)) {
        // Llama al método del controlador con los parámetros
        call_user_func_array([$controller, $method], $params);
    } else {
        // Método no encontrado
        header("HTTP/1.0 404 Not Found");
        echo "Método no encontrado";
    }
} else {
    // Controlador no encontrado
    header("HTTP/1.0 404 Not Found");
    echo "Controlador no encontrado";
}
?>