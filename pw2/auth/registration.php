<?php
// Muat fail sambungan database
require_once __DIR__ . '/../config/db_connection.php';

// Variable untuk mesej dan validation error
$message = '';
$messageType = '';
$fieldErrors = [];

// Simpan nilai form supaya boleh dipaparkan semula jika error
$form = [
	'name' => '',
	'matric_no' => '',
	'faculty' => '',
	'course' => '',
	'gender' => '',
	'address' => '',
	'phone' => '',
	'email' => '',
];

// Proses form register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
	// Ambil semua input dari form
	foreach ($form as $key => $value) {
		$form[$key] = trim((string) ($_POST[$key] ?? ''));
	}

	$form['matric_no'] = strtoupper($form['matric_no']);
	$password = (string) ($_POST['password'] ?? '');
	$confirmPassword = (string) ($_POST['confirm_password'] ?? '');
	$gender = normalize_gender($form['gender']);

	if (mb_strlen($form['name']) < 3 || mb_strlen($form['name']) > 100) {
		$fieldErrors['name'] = 'Name must be between 3 and 100 characters.';
	} elseif (!preg_match('/^[A-Za-z][A-Za-z\s\'\.-]{2,99}$/', $form['name'])) {
		$fieldErrors['name'] = 'Name can contain letters, spaces, apostrophes, dots, and hyphens only.';
	}

	if (!preg_match('/^[A-Za-z0-9\-\/]{3,30}$/', $form['matric_no'])) {
		$fieldErrors['matric_no'] = 'Matric No must be 3 to 30 characters and can include letters, numbers, -, /.';
	}

	if (mb_strlen($form['faculty']) < 2 || mb_strlen($form['faculty']) > 100) {
		$fieldErrors['faculty'] = 'Faculty must be between 2 and 100 characters.';
	}

	if (mb_strlen($form['course']) < 2 || mb_strlen($form['course']) > 100) {
		$fieldErrors['course'] = 'Course must be between 2 and 100 characters.';
	}

	if ($gender === '') {
		$fieldErrors['gender'] = 'Please select a valid gender.';
	}

	if (mb_strlen($form['address']) < 5 || mb_strlen($form['address']) > 500) {
		$fieldErrors['address'] = 'Address must be between 5 and 500 characters.';
	}

	if (!preg_match('/^[0-9+\-\s]{7,20}$/', $form['phone'])) {
		$fieldErrors['phone'] = 'Phone must be 7 to 20 characters and can include digits, +, -, spaces.';
	}

	if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($form['email']) > 100) {
		$fieldErrors['email'] = 'Please enter a valid email address.';
	}

	if (mb_strlen($password) < 8 || mb_strlen($password) > 72) {
		$fieldErrors['password'] = 'Password must be between 8 and 72 characters.';
	} elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,72}$/', $password)) {
		$fieldErrors['password'] = 'Password must include at least one letter and one number.';
	}

	if ($confirmPassword === '') {
		$fieldErrors['confirm_password'] = 'Please confirm the password.';
	} elseif (!hash_equals($password, $confirmPassword)) {
		$fieldErrors['confirm_password'] = 'Password confirmation does not match.';
	}

	// Jika ada error, paparkan mesej. Jika tiada, simpan ke database
	if (!empty($fieldErrors)) {
		$message = 'Please fix the highlighted fields and try again.';
		$messageType = 'danger';
	} else {
		// Hash password sebelum simpan
		$passwordHash = password_hash($password, PASSWORD_DEFAULT);
		$role = 'student';

		// Query untuk tambah student baru
		$stmt = $conn->prepare('INSERT INTO users (name, matric_no, faculty, course, gender, address, phone, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

		try {
			$stmt->bind_param(
				'ssssssssss',
				$form['name'],
				$form['matric_no'],
				$form['faculty'],
				$form['course'],
				$gender,
				$form['address'],
				$form['phone'],
				$form['email'],
				$passwordHash,
				$role
			);
			$stmt->execute();

			// Jika berjaya, kosongkan form
			$message = 'Registration successful. You can now login.';
			$messageType = 'success';
			foreach ($form as $key => $value) {
				$form[$key] = '';
			}
		} catch (mysqli_sql_exception $ex) {
			// Semak error duplicate untuk matric no atau email
			$messageType = 'danger';
			if ((int) $ex->getCode() === 1062) {
				$rawError = strtolower($ex->getMessage());
				if (strpos($rawError, 'matric_no') !== false) {
					$fieldErrors['matric_no'] = 'This matric number already exists.';
				} elseif (strpos($rawError, 'email') !== false) {
					$fieldErrors['email'] = 'This email is already in use.';
				}
				$message = 'Matric number or email already exists.';
			} else {
				$message = 'Registration failed. Please try again.';
			}
		}
	}
}
// Tajuk halaman register
$pageTitle = 'Register';
include __DIR__ . '/../includes/index_header.php';
include __DIR__ . '/../includes/index_navbar.php';
?>

<link rel="stylesheet" href="<?= e(app_url('/css/index/auth_registration.css')) ?>">

<main class="container py-5 auth-shell">
	<div class="auth-card p-4 p-md-5">
		<div class="text-center mb-4">
			<div class="auth-icon mb-4">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 11a4 4 0 1 0-6 0 6.2 6.2 0 0 0-4 5.8c0 .7.6 1.2 1.2 1.2h11.6c.7 0 1.2-.5 1.2-1.2A6.2 6.2 0 0 0 15 11Zm5.3-2.4H19V7.4a.8.8 0 0 0-1.6 0v1.2h-1.2a.8.8 0 0 0 0 1.6h1.2v1.2a.8.8 0 1 0 1.6 0v-1.2h1.2a.8.8 0 0 0 0-1.6Z"/></svg>
			</div>
			<h1 class="auth-title mb-3">Create Account</h1>
			<p class="auth-subtitle mb-0">Create your account to start borrowing and managing books.</p>
		</div>

		<?php if ($message !== ''): ?>
			<div class="alert alert-<?= e($messageType) ?> mb-4" role="alert"><?= e($message) ?></div>
		<?php endif; ?>

		<form method="POST" class="row g-3 needs-validation" id="registerForm" novalidate>
			<div class="col-md-6">
				<label class="visually-hidden" for="name">Name</label>
				<input class="form-control auth-input<?= isset($fieldErrors['name']) ? ' is-invalid' : '' ?>" id="name" type="text" name="name" placeholder="Name" value="<?= e($form['name']) ?>" required minlength="3" maxlength="100" autocomplete="name">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['name'] ?? 'Please provide a valid full name.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="matric_no">Matric No</label>
				<input class="form-control auth-input<?= isset($fieldErrors['matric_no']) ? ' is-invalid' : '' ?>" id="matric_no" type="text" name="matric_no" placeholder="Matric No" value="<?= e($form['matric_no']) ?>" required minlength="3" maxlength="30" pattern="[A-Za-z0-9\-/]{3,30}" autocomplete="off">
				<div class="form-text text-start">Allowed: letters, numbers, -, /</div>
				<div class="invalid-feedback text-start"><?= e($fieldErrors['matric_no'] ?? 'Please provide a valid matric number.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="faculty">Faculty</label>
				<input class="form-control auth-input<?= isset($fieldErrors['faculty']) ? ' is-invalid' : '' ?>" id="faculty" type="text" name="faculty" placeholder="Faculty" value="<?= e($form['faculty']) ?>" required minlength="2" maxlength="100">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['faculty'] ?? 'Faculty must be between 2 and 100 characters.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="gender">Gender</label>
				<select class="form-select auth-select<?= isset($fieldErrors['gender']) ? ' is-invalid' : '' ?>" id="gender" name="gender" required>
					<option value="">Select Gender</option>
					<option value="male" <?= $form['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
					<option value="female" <?= $form['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
					<option value="other" <?= $form['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
				</select>
				<div class="invalid-feedback text-start"><?= e($fieldErrors['gender'] ?? 'Please select a valid gender.') ?></div>
			</div>

			<div class="col-12">
				<label class="visually-hidden" for="course">Course</label>
				<input class="form-control auth-input<?= isset($fieldErrors['course']) ? ' is-invalid' : '' ?>" id="course" type="text" name="course" placeholder="Course" value="<?= e($form['course']) ?>" required minlength="2" maxlength="100">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['course'] ?? 'Course must be between 2 and 100 characters.') ?></div>
			</div>

			<div class="col-12">
				<label class="visually-hidden" for="address">Address</label>
				<textarea class="form-control auth-textarea<?= isset($fieldErrors['address']) ? ' is-invalid' : '' ?>" id="address" name="address" placeholder="Address" required minlength="5" maxlength="500"><?= e($form['address']) ?></textarea>
				<div class="invalid-feedback text-start"><?= e($fieldErrors['address'] ?? 'Address must be between 5 and 500 characters.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="phone">Phone</label>
				<input class="form-control auth-input<?= isset($fieldErrors['phone']) ? ' is-invalid' : '' ?>" id="phone" type="text" name="phone" placeholder="Phone" value="<?= e($form['phone']) ?>" required minlength="7" maxlength="20" pattern="[0-9+\-\s]{7,20}" autocomplete="tel">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['phone'] ?? 'Please provide a valid phone number.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="email">Email</label>
				<input class="form-control auth-input<?= isset($fieldErrors['email']) ? ' is-invalid' : '' ?>" id="email" type="email" name="email" placeholder="Email" value="<?= e($form['email']) ?>" autocomplete="email" required maxlength="100">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['email'] ?? 'Please provide a valid email address.') ?></div>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="password">Password</label>
				<div class="auth-password-wrap">
					<input class="form-control auth-input<?= isset($fieldErrors['password']) ? ' is-invalid' : '' ?>" id="password" type="password" name="password" placeholder="Password" autocomplete="new-password" required minlength="8" maxlength="72">
					<button class="auth-toggle" type="button" id="togglePassword" aria-controls="password" aria-label="Show password">Show</button>
				</div>
				<div class="invalid-feedback d-block text-start"><?= e($fieldErrors['password'] ?? 'Password must be 8-72 characters and include letters and numbers.') ?></div>
				<small class="text-muted d-block mt-1 text-start">Use at least 8 characters with letters and numbers.</small>
			</div>

			<div class="col-md-6">
				<label class="visually-hidden" for="confirm_password">Confirm Password</label>
				<input class="form-control auth-input<?= isset($fieldErrors['confirm_password']) ? ' is-invalid' : '' ?>" id="confirm_password" type="password" name="confirm_password" placeholder="Confirm Password" autocomplete="new-password" required minlength="8" maxlength="72">
				<div class="invalid-feedback text-start"><?= e($fieldErrors['confirm_password'] ?? 'Please confirm the password.') ?></div>
			</div>

			<div class="col-12">
				<button class="btn btn-primary auth-submit w-100" type="submit" name="register">Register</button>
			</div>

			<div class="col-12 text-center">
				<p class="auth-hint mb-0">Use a valid email and strong password to secure your account.</p>
				<p class="auth-login-link mb-0 mt-2">Already have an account? <a href="<?= e(app_url('/login.php')) ?>">Login here</a></p>
			</div>
		</form>
	</div>
</main>

<script>
	(function () {
		// Setup form and password fields.
		const form = document.getElementById('registerForm');
		const toggleBtn = document.getElementById('togglePassword');
		const passwordInput = document.getElementById('password');
		const confirmPasswordInput = document.getElementById('confirm_password');

		if (toggleBtn && passwordInput) {
			toggleBtn.addEventListener('click', function () {
				const isHidden = passwordInput.type === 'password';
				passwordInput.type = isHidden ? 'text' : 'password';
				toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
				toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
			});
		}

		// Keep confirm password validity synced with password field.
		function syncConfirmPasswordValidity() {
			if (!confirmPasswordInput || !passwordInput) {
				return;
			}
			if (confirmPasswordInput.value !== passwordInput.value) {
				confirmPasswordInput.setCustomValidity('Password confirmation does not match.');
			} else {
				confirmPasswordInput.setCustomValidity('');
			}
		}

		if (confirmPasswordInput && passwordInput) {
			confirmPasswordInput.addEventListener('input', syncConfirmPasswordValidity);
			passwordInput.addEventListener('input', syncConfirmPasswordValidity);
		}

		if (form) {
			// Trigger browser validation styles on submit.
			form.addEventListener('submit', function (event) {
				syncConfirmPasswordValidity();
				if (!form.checkValidity()) {
					event.preventDefault();
					event.stopPropagation();
				}
				form.classList.add('was-validated');
			});
		}
	})();
</script>

<?php include __DIR__ . '/../includes/index_footer.php'; ?>

