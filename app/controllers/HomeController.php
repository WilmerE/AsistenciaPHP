<?php
class HomeController {
    public function index() {
        header("Location: index.php?url=auth/login");
        exit;
    }
}
?>