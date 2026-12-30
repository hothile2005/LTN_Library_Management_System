
<?php

/**
 * Check whether the user is logged in.
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}


/**
 * Require user to log in.
 */
function requireLogin()
{
    if (!isLoggedIn()) {

        header('Location: index.php?url=auth/login');
        exit;
    }
}


/**
 * Check whether the user has the required role.
 */
function hasRole($role)
{
    return isLoggedIn() &&
           isset($_SESSION['role']) &&
           $_SESSION['role'] === $role;
}


/**
 * Require a specific role.
 */
function requireRole($role)
{
    requireLogin();

    if (!hasRole($role)) {

        http_response_code(403);

        echo '403 - Access Denied';
        exit;
    }
}
?>