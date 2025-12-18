<?php
// public/index.php

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('VIEW_PATH', BASE_PATH . '/views');

// Simple Autoloader
spl_autoload_register(function ($class) {
    // Convert namespace backslashes to directory separators
    $path = BASE_PATH . '/src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

use Core\Router;

$router = new Router();
$router->handle($page);
