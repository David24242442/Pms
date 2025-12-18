<?php
namespace Controllers;

class DashboardController {
    public function index() {
        $view = 'dashboard';
        require_once VIEW_PATH . '/layouts/main.php';
    }

    public function upload() {
        $view = 'dashboard';
        $isUpload = true;
        require_once VIEW_PATH . '/layouts/main.php';
    }

    public function appraisal() {
        $view = 'appraisal';
        require_once VIEW_PATH . '/layouts/main.php';
    }

    public function hr() {
        $view = 'hr';
        require_once VIEW_PATH . '/layouts/main.php';
    }
}
