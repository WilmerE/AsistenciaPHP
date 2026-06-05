<?php
// Clase base para todos los controladores
class Controller {
    public function __construct() {
        // base constructor left intentionally empty
    }
    // Carga un modelo por nombre
    public function loadModel($model) {
        $file = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($file)) {
            require_once $file;
            return new $model();
        }
        return null;
    }

    // Renderiza una vista y pasa datos a ella
    public function render($view, $data = []) {
        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }
}
?>