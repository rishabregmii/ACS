<?php
include 'database.php';
include 'session.php';

// Fetch user info
$user_id = $_SESSION['user_id'];
$stmt = $connection->prepare("SELECT firstname, lastname FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-gradient-primary d-flex vh-100 justify-content-center align-items-center">

    <div class="card text-center shadow-lg p-4" style="max-width: 400px;">
        <div class="card-body">
            <h1 class="card-title mb-3">Welcome</h1>
            <p class="card-text mb-4">Hello, <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>!</p>
            <a href="reset.php" class="btn btn-primary me-2">Change Password</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>