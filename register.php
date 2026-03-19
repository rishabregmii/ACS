<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
	<div class="container mt-5">
		<div class="row justify-content-center">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header bg-primary text-white">
						<h4 class="mb-0">Register</h4>
					</div>
					<div class="card-body">

						<!-- Display server-side error messages -->
						<?php
						if (isset($_SESSION['captcha_error'])) {
							echo '<div class="alert alert-danger">'.$_SESSION['captcha_error'].'</div>';
							unset($_SESSION['captcha_error']);
						}
						?>

						<form id="registerForm" action="register_action.php" method="POST">
							<div class="mb-3">
								<label class="form-label">First Name</label>
								<input type="text" class="form-control" name="firstname" maxlength="50" placeholder="Enter First Name" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Last Name</label>
								<input type="text" class="form-control" name="lastname" maxlength="50" placeholder="Enter Last Name" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Email</label>
								<input type="email" class="form-control" name="email" maxlength="100" placeholder="Enter Email" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Phone Number</label>
								<input type="text" class="form-control" name="phoneno" maxlength="15" placeholder="Enter Phone Number" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Username</label>
								<input type="text" class="form-control" name="username" maxlength="50" placeholder="Enter Username" required>
							</div>

							<div class="mb-3">
								<label class="form-label">Password</label>
								<input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>

								<div class="mt-2">
									<small>Password must include:</small>
									<ul style="list-style:none;padding-left:0">
										<li id="length" style="color:red">❌ At least 8 characters</li>
										<li id="upper" style="color:red">❌ An uppercase letter</li>
										<li id="lower" style="color:red">❌ A lowercase letter</li>
										<li id="number" style="color:red">❌ A number</li>
										<li id="special" style="color:red">❌ A special character</li>
									</ul>
									<ul style="list-style:none;padding-left:0">
										<div class="mt-2">
											<div style="background:#e0e0e0;height:8px;border-radius:5px;">
												<div id="strengthBar" style="height:8px;width:0%;background:red;border-radius:5px;"></div>
											</div>
											<small id="strengthText"></small>
										</div>
									</ul>
								</div>
							</div>

							<div class="mb-3">
								<label class="form-label">Confirm Password</label>
								<input type="password" class="form-control" id="confirmPassword" name="confirmpassword" placeholder="Re-enter Password" required>
								<small id="matchMessage"></small>
							</div>

							<div class="mb-3 p-3" style="background:#f5f5f5;border-radius:8px;">
								<label class="form-label fw-bold">Captcha <span style="color:red">*</span></label>

								<div class="d-flex align-items-center gap-2">
									<div class="g-recaptcha" data-sitekey="6LftKo0sAAAAAMwUMY8C44Xkquhd_x5RYeuRK4Ce"></div>
								</div>

								<div id="captchaError" style="color:red;font-size:14px;margin-top:5px;"></div>
							</div>

							<div class="d-grid">
								<button type="submit" class="btn btn-primary">Register</button>
							</div>
						</form>

						<p class="mt-3 text-center">
							Already have an account? <a href="login.php">Login here</a>
                        </p>
					</div>
				</div>
			</div>
		</div>
	</div>

<script src="password_checker.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>