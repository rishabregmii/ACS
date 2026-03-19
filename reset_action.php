<?php
session_start();
include 'database.php';

// Check session
if (!isset($_SESSION['reset_user'])) {
    header("Location: email.php");
    exit();
}

// Prevent session fixation
session_regenerate_id(true);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $newpassword = $_POST['newpassword'] ?? '';
    $confirmpassword = $_POST['confirmpassword'] ?? '';

    if ($newpassword !== $confirmpassword) {
        // Optionally, you can store an error in session to show on reset.php
        $_SESSION['reset_error'] = 'Passwords do not match.';
        header("Location: reset.php");
        exit();
    }

    $user_id = $_SESSION['reset_user'];

    // Check last 5 passwords
    $stmt = $connection->prepare("SELECT password_hash FROM password_history WHERE user_id = ? ORDER BY changed_at DESC LIMIT 5");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (password_verify($newpassword, $row['password_hash'])) {
            $_SESSION['reset_error'] = 'You cannot reuse previously used password.';
            header("Location: reset.php");
            exit();
        }
    }
    $stmt->close();

    // Hash new password
    $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);

    // Update users table
    $stmt = $connection->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed_password, $user_id);
    $stmt->execute();
    $stmt->close();

    // Insert into password_history
    $stmt = $connection->prepare("INSERT INTO password_history (user_id, password_hash, changed_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("is", $user_id, $hashed_password);
    $stmt->execute();
    $stmt->close();

    // Destroy reset session
    unset($_SESSION['reset_user']);

    // Redirect to login.php
    header("Location: login.php");
    exit();
}