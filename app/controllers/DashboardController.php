<?php
class DashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /auth/login");
            exit;
        }
    }

    public function index() {
        $username = $_SESSION['username'];
        require __DIR__ . '/../views/dashboard/index.php';
    }
}
?>