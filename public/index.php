
<?php

// 1. Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Get requested URL
$url = $_GET['url'] ?? 'home/index';

// 3. Define routes
switch ($url) {

    // Homepage
    case 'home/index':
        require_once __DIR__ . '/../app/views/index.php';
        break;

    // Login
    case 'auth/login':
        require_once __DIR__ . '/../app/controllers/auth_controller.php';
        loginController();
        break;

    // Logout
    case 'auth/logout':
        require_once __DIR__ . '/../app/controllers/auth_controller.php';
        logoutController();
        break;

    // Not found
    default:
        http_response_code(404);
        echo '404 - Page Not Found';
        break;
}
?>