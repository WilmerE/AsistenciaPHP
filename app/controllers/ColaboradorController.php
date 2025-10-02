<?php
class ColaboradorController extends Controller {
    private $model;
    public function __construct() {
        $this->model = $this->loadModel('Colaborador');
    }

    public function index() {
        $colaboradores = $this->model->getAll();
        require __DIR__ . '/../views/colaborador/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header('Location: /colaborador/index'); exit;
        }
        require __DIR__ . '/../views/colaborador/form.php';
    }

    public function edit($id = null) {
        if (!$id) { echo "ID requerido"; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header('Location: /colaborador/index'); exit;
        }
        $colaborador = $this->model->getById($id);
        require __DIR__ . '/../views/colaborador/form.php';
    }

    public function delete($id = null) {
        if ($id) $this->model->delete($id);
        header('Location: /colaborador/index'); exit;
    }
}
?>