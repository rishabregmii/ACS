<?php
session_start();
$msg = "";
if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
}

// Redirect to email page if user_id not set
if(!isset($_SESSION['user_id'])){
    header("Location: email.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Enter OTP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Enter OTP</h4>
        </div>
        <div class="card-body">
          <?php if(!empty($msg)){ echo "<div class='alert alert-danger'>$msg</div>"; } ?>

          <form action="otp_action.php" method="POST">
            <div class="mb-3">
              <label class="form-label">OTP</label>
              <input type="text" name="otp" class="form-control" placeholder="Enter Verification Code" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Verify OTP</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>