<?php
namespace Core;

class Router {
    public function handle($page) {
        switch ($page) {
            case 'dashboard':
            case 'upload':
                $controller = new \Controllers\DashboardController();
                if ($page == 'upload') {
                    $controller->upload();
                } else {
                    $controller->index();
                }
                break;
            case 'appraisal':
                $controller = new \Controllers\DashboardController(); // Using same for now
                $controller->appraisal();
                break;
            case 'hr':
                $controller = new \Controllers\DashboardController(); // To be split if large
                $controller->hr();
                break;
            default:
                header("HTTP/1.0 404 Not Found");
                echo "404 Page Not Found";
                break;
        }
    }
}
