
<?php

require_once __DIR__ . '/../models/user.php';

/**
 * Handle user login.
 */
function loginController()
{
    $error = '';

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Get form data
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate input
        if ($email === '' || $password === '') {

            $error = 'Please enter your email and password.';

        } else {

            // Find user by email
            $user = getUserByEmail($email);

            // Check account and password
            $passwordValid = false;

            if ($user) {

                // Support hashed passwords
                if (password_verify($password, $user['password'])) {
                    $passwordValid = true;

                // Temporarily support current plaintext passwords
                } elseif (hash_equals((string) $user['password'], $password)) {
                    $passwordValid = true;
                }
            }

            if ($user && $passwordValid) {

                // Validate user role
                if (
                    $user['role'] !== 'Staff' &&
                    $user['role'] !== 'Member'
                ) {
                    $error = 'Your account role is not valid.';

                } else {

                    // Regenerate session ID
                    session_regenerate_id(true);

                    // Save user information
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    // Redirect to homepage
                    header('Location: index.php?url=home/index');
                    exit;
                }

            } else {

                $error = 'Invalid email or password.';
            }
        }
    }

    // Display login page
    require __DIR__ . '/../views/auth/login.php';
}


/**
 * Handle user logout.
 */
function logoutController()
{
    // Remove all session data
    $_SESSION = [];

    // Destroy current session
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    // Redirect to homepage
    header('Location: index.php?url=home/index');
    exit;
}
?>