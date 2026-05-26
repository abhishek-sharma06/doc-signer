<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

// Simple autoloader
spl_autoload_register(function ($class) {
    // App\Core\Router -> app/Core/Router.php
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// --- Routes ---

// Home / Landing
$router->get('/', 'AuthController', 'login');

// Auth Routes
$router->get('/login', 'AuthController', 'login');
$router->post('/login', 'AuthController', 'loginSubmit');
$router->get('/register', 'AuthController', 'register');
$router->post('/register', 'AuthController', 'registerSubmit');
$router->get('/logout', 'AuthController', 'logout');
$router->get('/reset-admin-password', 'AuthController', 'resetAdminPassword');

// User Routes (Need Middleware in real app)
$router->get('/user/dashboard', 'UserController', 'dashboard');
$router->get('/user/profile', 'UserController', 'profile');
$router->post('/user/profile', 'UserController', 'profileSubmit');
$router->get('/user/sign/{id}', 'UserController', 'signDocument');
$router->post('/user/sign/{id}', 'UserController', 'signDocumentSubmit');
$router->get('/user/receipt/{id}', 'UserController', 'viewReceipt');
$router->post('/user/decline/{id}', 'UserController', 'declineDocument');

// Admin Routes (Need Middleware in real app)
$router->get('/admin/login', 'AdminController', 'login');
$router->post('/admin/login', 'AdminController', 'loginSubmit');
$router->get('/admin/dashboard', 'AdminController', 'dashboard');
$router->post('/admin/upload', 'AdminController', 'uploadDocument');
$router->post('/admin/assign', 'AdminController', 'assignDocument');
$router->get('/admin/receipt/{id}', 'AdminController', 'viewReceipt');
$router->post('/admin/delete-assignment/{id}', 'AdminController', 'deleteAssignment');

// Dispatch
$url = isset($_GET['url']) ? '/' . rtrim($_GET['url'], '/') : '/';
$router->dispatch($url, $_SERVER['REQUEST_METHOD']);
