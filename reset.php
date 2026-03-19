<?php
session_start();

// Check if user came from number.php/OTP flow
if (!isset($_SESSION['reset_user']) || empty($_SESSION['reset_user'])) {
    header("Location: email.php");
    exit();
}

// Capture error message if any
$error_message = '';
if (isset($_SESSION['reset_error'])) {
    $error_message = $_SESSION['reset_error'];
    unset($_SESSION['reset_error']);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Reset Password</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
	<div class="container mt-5">
		<div class="row justify-content-center">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header bg-primary text-white">
						<h4 class="mb-0">Reset Password</h4>
					</div>
					<div class="card-body">

                        <!-- Message container -->
                        <?php if(!empty($error_message)): ?>
                            <div class="alert alert-danger"><?= $error_message ?></div>
                        <?php endif; ?>

						<form id="resetForm" method="POST" action="reset_action.php">
							<div class="mb-3">
								<label class="form-label">New Password</label>
								<input type="password" class="form-control" id="password" name="newpassword" placeholder="Enter Password" required>

								<div class="mt-2">
									<small>Password must include:</small>
									<ul style="list-style:none;padding-left:0">
										<li id="length" style="color:red">❌ At least 8 characters</li>
										<li id="upper" style="color:red">❌ An uppercase letter</li>
										<li id="lower" style="color:red">❌ A lowercase letter</li>
										<li id="number" style="color:red">❌ A number</li>
										<li id="special" style="color:red">❌ A special character</li>
									</ul>
									<div class="mt-2">
										<div style="background:#e0e0e0;height:8px;border-radius:5px;">
											<div id="strengthBar" style="height:8px;width:0%;background:red;border-radius:5px;"></div>
										</div>
										<small id="strengthText"></small>
									</div>
								</div>
							</div>

							<div class="mb-3">
								<label class="form-label">Confirm Password</label>
								<input type="password" class="form-control" id="confirmPassword" name="confirmpassword" placeholder="Re-enter Password" required>
								<small id="matchMessage"></small>
							</div>

                            <div class="d-grid">
								<button type="submit" class="btn btn-primary">Reset Password</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<script src="password_checker.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>