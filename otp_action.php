<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check session
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['otp_purpose'])) {
        header("Location: email.php");
        exit;
    }

    $entered_otp = trim($_POST['otp']);
    $user_id = $_SESSION['user_id'];

    if (empty($entered_otp)) {
        header("Location: otp.php?msg=Please enter OTP");
        exit;
    }

    // Check OTP in database
    $stmt = $connection->prepare("SELECT id FROM otp_verification 
        WHERE user_id=? AND otp=? AND expires_at > NOW() 
        ORDER BY created_at DESC LIMIT 1");

    $stmt->bind_param("ii", $user_id, $entered_otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        // Delete OTP after successful verification
        $delete = $connection->prepare("DELETE FROM otp_verification WHERE user_id=?");
        $delete->bind_param("i", $user_id);
        $delete->execute();

        // Check purpose (LOGIN or RESET)
        if ($_SESSION['otp_purpose'] == "login") {

            $_SESSION['loggedin'] = true;

            header("Location: index.php");
            exit;

        } elseif ($_SESSION['otp_purpose'] == "reset") {

            $_SESSION['reset_user'] = $user_id;

            header("Location: reset.php");
            exit;
        }

    } else {
        header("Location: otp.php?msg=Invalid or expired OTP");
        exit;
    }

} else {
    header("Location: otp.php");
    exit;
}
?>