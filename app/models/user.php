
<?php

require_once __DIR__ . '/../../config/connect.php';

function getUserByEmail($email)
{
    global $conn;

    $sql = "SELECT user_id, full_name, email, phone, password, role
            FROM users
            WHERE email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    $stmt->close();

    return $user ?: null;
}
?>
