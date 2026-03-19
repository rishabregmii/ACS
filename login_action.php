<?php
session_start();
include 'database.php';
require 'send_email.php';

$max_attempts = 3;
$lock_time = 900; // 15 minutes

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // CAPTCHA
    $recaptcha_secret = "6LftKo0sAAAAACBDGzwNT2u3HQShXil3fCTP_q0C";
    $response = $_POST['g-recaptcha-response'];

    if (empty($response)) {
        $_SESSION['captcha_error'] = "Please verify you are human";
        header("Location: login.php");
        exit();
    }

    // Use cURL
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $data = [
        'secret' => $recaptcha_secret,
        'response' => $response
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $verify = curl_exec($ch);
    curl_close($ch);

    $captcha_success = json_decode($verify);

    if (!$captcha_success->success) {
        $_SESSION['captcha_error'] = "Captcha verification failed";
        header("Location: login.php");
        exit();
    }

    // INPUT
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // GET USER
    $stmt = $connection->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows == 1) {

        $user = $user_result->fetch_assoc();
        $user_id = $user['id'];

        // GET USER LOG
        $log_stmt = $connection->prepare("SELECT * FROM user_logs WHERE user_id=?");
        $log_stmt->bind_param("i", $user_id);
        $log_stmt->execute();
        $log_result = $log_stmt->get_result();

        if ($log_result->num_rows == 1) {
            $log = $log_result->fetch_assoc();
        } else {
            $insert = $connection->prepare("INSERT INTO user_logs(user_id, failed_attempts, lock_time) VALUES(?,0,0)");
            $insert->bind_param("i", $user_id);
            $insert->execute();
            $log = ['failed_attempts' => 0, 'lock_time' => 0];
        }

        // CHECK LOCK
        $remaining = ($log['lock_time'] > 0) ? $lock_time - (time() - $log['lock_time']) : 0;

        if ($log['failed_attempts'] >= $max_attempts && $remaining > 0) {
            $_SESSION['error'] = "Account locked. Try again after " . ceil($remaining / 60) . " minutes.";
            header("Location: login.php");
            exit();
        }

        // RESET IF LOCK EXPIRED
        if ($log['lock_time'] > 0 && $remaining <= 0) {
            $reset = $connection->prepare("UPDATE user_logs SET failed_attempts=0, lock_time=0 WHERE user_id=?");
            $reset->bind_param("i", $user_id);
            $reset->execute();
            $log['failed_attempts'] = 0;
        }

        // PASSWORD CHECK
        if (password_verify($password, $user['password'])) {

            // RESET LOG
            $reset = $connection->prepare("UPDATE user_logs SET failed_attempts=0, lock_time=0 WHERE user_id=?");
            $reset->bind_param("i", $user_id);
            $reset->execute();

            $_SESSION['user_id'] = $user_id;

            // MFA OTP
            $otp = random_int(100000, 999999);

            $connection->query("DELETE FROM otp_verification WHERE user_id=$user_id");

            $stmt = $connection->prepare("INSERT INTO otp_verification (user_id, otp, created_at, expires_at)
                VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 5 MINUTE))");
            $stmt->bind_param("ii", $user_id, $otp);
            $stmt->execute();

            $_SESSION['otp_purpose'] = "login";

            // Send email
            send_email($user['email'], "Login OTP", "Your OTP is: $otp");

            header("Location: otp.php");
            exit();

        } else {

            // WRONG PASSWORD
            $attempts = $log['failed_attempts'] + 1;

            if ($attempts >= $max_attempts) {

                // LOCK ACCOUNT
                $lock = time();

                $update = $connection->prepare(
                    "UPDATE user_logs SET failed_attempts=?, lock_time=? WHERE user_id=?"
                );
                $update->bind_param("iii", $attempts, $lock, $user_id);
                $update->execute();

                $_SESSION['error'] = "Account locked for 15 minutes after 3 failed attempts.";

            } else {

                // Update attempts
                $update = $connection->prepare(
                    "UPDATE user_logs SET failed_attempts=? WHERE user_id=?"
                );
                $update->bind_param("ii", $attempts, $user_id);
                $update->execute();

                // Same message for 1st & 2nd attempts
                $_SESSION['error'] = "Invalid username or password.";
            }

            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['error'] = "Invalid username or password.";
        header("Location: login.php");
        exit();
    }
}
?>