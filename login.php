<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
	<div class="row justify-content-center">
		<div class="col-md-6">
			<div class="card">

				<div class="card-header bg-primary text-white">
					<h4 class="mb-0">Login</h4>
				</div>

				<div class="card-body">

					<!-- CAPTCHA ERROR -->
					<?php
					if (isset($_SESSION['captcha_error'])) {
						echo '<div class="alert alert-danger">'.$_SESSION['captcha_error'].'</div>';
						unset($_SESSION['captcha_error']);
					}
					?>

					<!-- LOGIN / LOCK ERROR -->
					<?php
					if (isset($_SESSION['error'])) {
						echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
						unset($_SESSION['error']);
					}
					?>

					<form action="login_action.php" method="POST">

						<div class="mb-3">
							<label class="form-label">Username</label>
							<input type="text" class="form-control" name="username" placeholder="Enter Username" required>
						</div>

						<div class="mb-3">
							<label class="form-label">Password</label>
							<input type="password" class="form-control" name="password" placeholder="Enter Password" required>
						</div>

						<div class="mb-3">
							<input type="checkbox" name="rememberme"> Remember me
						</div>

						<div class="mb-3 p-3" style="background:#f5f5f5;border-radius:8px;">
								<label class="form-label fw-bold">Captcha <span style="color:red">*</span></label>

								<div class="d-flex align-items-center gap-2">
									<div class="g-recaptcha" data-sitekey="6LftKo0sAAAAAMwUMY8C44Xkquhd_x5RYeuRK4Ce"></div>
								</div>

								<div id="captchaError" style="color:red;font-size:14px;margin-top:5px;"></div>
							</div>

						<button type="submit" class="btn btn-primary w-100">Login</button>

					</form>

					<p class="mt-3 text-center">
						Don't have an account? <a href="register.php">Register</a>
					</p>

					<p class="text-end">
						<a href="email.php">Forgot Password?</a>
					</p>

				</div>

			</div>
		</div>
	</div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>