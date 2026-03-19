<?php
session_start();
include 'database.php';
require 'send_email.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email_input = trim($_POST['email']);

    if (empty($email_input)) {
        header("Location: email.php?msg=Email is required");
        exit;
    }

    // Check if email exists
    $stmt = $connection->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        // Store user_id in session
        $_SESSION['user_id'] = $user_id;

        // Set purpose for OTP (RESET FLOW)
        $_SESSION['otp_purpose'] = "reset";

        // Generate OTP
        $otp = random_int(100000, 999999);

        // Delete old OTPs
        $stmt = $connection->prepare("DELETE FROM otp_verification WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Insert new OTP
        $stmt = $connection->prepare("INSERT INTO otp_verification (user_id, otp, created_at, expires_at)
            VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 5 MINUTE))");
        $stmt->bind_param("ii", $user_id, $otp);
        $stmt->execute();

        // Email content
        $subject = "Password Reset OTP";
        $body = "<h3>Password Reset OTP</h3>
                 <p>Your OTP is: <b>$otp</b></p>
                 <p>It will expire in 5 minutes.</p>";

        // Send email
        if (!send_email($email_input, $subject, $body)) {
            header("Location: email.php?msg=Failed to send OTP");
            exit;
        }

        // Redirect to OTP page
        header("Location: otp.php");
        exit;

    } else {
        header("Location: email.php?msg=Email not recognized");
        exit;
    }

} else {
    header("Location: email.php");
    exit;
}
?>