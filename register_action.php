<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phonenumber = trim($_POST['phoneno']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    $recaptcha_secret = "6LftKo0sAAAAACBDGzwNT2u3HQShXil3fCTP_q0C";
    $response = $_POST['g-recaptcha-response'];

    // Check if captcha completed
    if (empty($response)) {
        $_SESSION['captcha_error'] = "Please verify you are human";
        header("Location: register.php");
        exit();
    }

    // Verify with Google
    $verify = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$response}"
    );

    $captcha_success = json_decode($verify);

    if (!$captcha_success->success) {
        $_SESSION['captcha_error'] = "Captcha verification failed";
        header("Location: register.php");
        exit();
    }

    // Password match
    if ($password !== $confirmpassword) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: register.php");
        exit();
    }

    // Check duplicates
    $stmt = $connection->prepare("SELECT id FROM users WHERE username=? OR email=? OR phoneno=?");
    $stmt->bind_param("sss", $username, $email, $phonenumber);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username, email, or phone already exists";
        header("Location: register.php");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $connection->prepare("INSERT INTO users (firstname, lastname, email, phoneno, username, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $firstname, $lastname, $email, $phonenumber, $username, $hashed_password);
    $stmt->execute();

    $user_id = $stmt->insert_id;

    // Password history
    $history = $connection->prepare("INSERT INTO password_history (user_id, password_hash) VALUES (?, ?)");
    $history->bind_param("is", $user_id, $hashed_password);
    $history->execute();

    header("Location: login.php");
    exit();
}
?>