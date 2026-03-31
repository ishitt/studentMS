<?php
// Muat fail sambungan database
require_once __DIR__ . '/../config/db_connection.php';

// Jika user sudah login, terus pergi ke dashboard
if (current_user_id() > 0) {
	$role = isset($_SESSION['role']) ? (string) $_SESSION['role'] : '';

	if ($role === 'admin') {
		redirect_to('/users/admin/admin_dashboard.php');
	}

	redirect_to('/users/student/student_dashboard.php');
}

// Variable untuk mesej ralat
$error = '';

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
	$email = trim((string) ($_POST['email'] ?? ''));
	$password = (string) ($_POST['password'] ?? '');

	// Semak input asas dahulu
	if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
		$error = 'Please provide valid login credentials.';
	} else {
		// Query untuk cari user berdasarkan email
		$stmt = $conn->prepare('SELECT id, password, role, deleted_at FROM users WHERE email = ? LIMIT 1');
		$stmt->bind_param('s', $email);
		$stmt->execute();
		$result = $stmt->get_result();
		$user = $result->fetch_assoc();

		// Semak user wujud atau tidak
		if (!$user) {
			$error = 'Invalid email or password.';
		} elseif (!password_verify($password, (string) $user['password'])) {
			$error = 'Invalid email or password.';
		} elseif ($user['deleted_at'] !== null) {
			$error = 'Your account is inactive. Contact administrator.';
		} else {
			// Simpan maklumat user dalam session
			session_regenerate_id(true);
			$_SESSION['user_id'] = (int) $user['id'];
			$_SESSION['role'] = (string) $user['role'];

			// Redirect ikut role user
			if ($user['role'] === 'admin') {
				redirect_to('/users/admin/admin_dashboard.php');
			}

			redirect_to('/users/student/student_dashboard.php');
		}
	}
}

// Variable untuk paparan halaman
$pageTitle = 'Login';
$emailValue = trim((string) ($_POST['email'] ?? ''));

// Muatkan header dan navbar
include __DIR__ . '/../includes/index_header.php';
include __DIR__ . '/../includes/index_navbar.php';
?>

<link rel="stylesheet" href="<?= e(app_url('/css/index/auth_login.css')) ?>">

<main class="container py-5 auth-shell">
	<div class="auth-card p-4 p-md-5">
		<div class="text-center mb-4">
			<div class="auth-icon mb-4">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.4 0 4.4-2 4.4-4.5S14.4 3 12 3 7.6 5 7.6 7.5 9.6 12 12 12Zm0 2c-3.2 0-6.6 1.6-6.6 4.7V21h13.2v-2.3C18.6 15.6 15.2 14 12 14Zm9.2-4.2h-1V8.6a.8.8 0 1 0-1.6 0v1.2h-1a.8.8 0 0 0-.8.8v3.8c0 .4.3.8.8.8h3.6c.4 0 .8-.3.8-.8v-3.8a.8.8 0 0 0-.8-.8Z"/></svg>
			</div>
			<h1 class="auth-title mb-3">Welcome Back</h1>
			<p class="auth-subtitle mb-0">Login to continue using your StudentMS account.</p>
		</div>

		<?php if ($error !== ''): ?>
			<div class="alert alert-danger mb-4" role="alert"><?= e($error) ?></div>
		<?php endif; ?>

		<form method="POST" class="d-grid gap-3" novalidate>
			<div>
				<label class="auth-label" for="email">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.8 5h16.4A1.8 1.8 0 0 1 22 6.8v10.4a1.8 1.8 0 0 1-1.8 1.8H3.8A1.8 1.8 0 0 1 2 17.2V6.8A1.8 1.8 0 0 1 3.8 5Zm16.4 1.6H3.8a.2.2 0 0 0-.2.2v.2l8.4 5.7 8.4-5.7v-.2a.2.2 0 0 0-.2-.2Zm0 10.8a.2.2 0 0 0 .2-.2V8.9l-8 5.4a.8.8 0 0 1-.9 0l-8-5.4v8.3c0 .1.1.2.2.2h16.5Z"/></svg>
					Email
				</label>
				<input class="form-control auth-input" id="email" type="email" name="email" value="<?= e($emailValue) ?>" placeholder="user@gmail.com" autocomplete="email" required>
			</div>

			<div>
				<label class="auth-label" for="password">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3.4 8V7a3.4 3.4 0 1 1 6.8 0v3H8.6Z"/></svg>
					Password
				</label>
				<div class="auth-password-wrap">
					<input class="form-control auth-input" id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
					<button class="auth-toggle" type="button" id="togglePassword" aria-controls="password" aria-label="Show password">Show</button>
				</div>
			</div>

			<button class="btn btn-primary auth-submit" type="submit" name="login">Login</button>

			<p class="auth-hint text-center mb-0">Use your registered email and password to access your dashboard.</p>
			<p class="auth-register text-center mb-0 mt-2">New user? <a href="<?= e(app_url('/register.php')) ?>">Create an account</a></p>
		</form>
	</div>
</main>

<script>
	(function () {
		// Toggle password visibility in login form.
		const toggleBtn = document.getElementById('togglePassword');
		const passwordInput = document.getElementById('password');

		if (!toggleBtn || !passwordInput) {
			return;
		}

		toggleBtn.addEventListener('click', function () {
			const isHidden = passwordInput.type === 'password';
			passwordInput.type = isHidden ? 'text' : 'password';
			toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
			toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
		});
	})();
</script>

<?php include __DIR__ . '/../includes/index_footer.php'; ?>

