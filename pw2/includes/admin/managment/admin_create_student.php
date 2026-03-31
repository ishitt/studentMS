<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../../config/db_connection.php';
require_role('admin');

// Variable untuk mesej dan validation error
$message = '';
$messageType = '';
$fieldErrors = [];

// Simpan nilai form supaya tidak hilang jika ada error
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

// Proses form tambah student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	foreach ($form as $k => $v) {
		$form[$k] = trim((string) ($_POST[$k] ?? ''));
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

	if (!preg_match('/^[0-9+\-\s]{7,20}$/', $form['phone'])) {
		$fieldErrors['phone'] = 'Phone must be 7 to 20 characters and can include digits, +, -, spaces.';
	}

	if (mb_strlen($form['address']) < 5 || mb_strlen($form['address']) > 500) {
		$fieldErrors['address'] = 'Address must be between 5 and 500 characters.';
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
		$hash = password_hash($password, PASSWORD_DEFAULT);
		$role = 'student';

		// Query untuk tambah student baru
		$stmt = $conn->prepare('INSERT INTO users (name, matric_no, faculty, course, gender, address, phone, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
		try {
			$stmt->bind_param('ssssssssss', $form['name'], $form['matric_no'], $form['faculty'], $form['course'], $gender, $form['address'], $form['phone'], $form['email'], $hash, $role);
			$stmt->execute();
			$message = 'Student created successfully.';
			$messageType = 'success';
			// Kosongkan semula form selepas berjaya
			foreach ($form as $k => $v) {
				$form[$k] = '';
			}
		} catch (mysqli_sql_exception $ex) {
			// Semak error duplicate data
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
				$message = 'Failed to create student. Please try again.';
			}
		}
	}
}

// Tajuk halaman admin
$adminPageTitle = 'Create Student';
include __DIR__ . '/../../admin/admin_header.php';
?>

<?php
$showSuccessModal = $message !== '' && $messageType === 'success';
$showErrorModal = $message !== '' && $messageType === 'danger';
$initialModalType = $showSuccessModal ? 'success' : ($showErrorModal ? 'danger' : '');
?>

<div class="modal fade" id="createStudentResultModal" tabindex="-1" aria-labelledby="createStudentResultModalLabel" aria-hidden="true" data-initial-type="<?= e($initialModalType) ?>">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content border-0 shadow">
			<div class="modal-header <?= $showSuccessModal ? 'bg-success-subtle' : ($showErrorModal ? 'bg-danger-subtle' : '') ?>" id="createStudentResultModalHeader">
				<h5 class="modal-title d-flex align-items-center gap-2" id="createStudentResultModalLabel">
					<span class="text-success <?= $showSuccessModal ? '' : 'd-none' ?>" id="resultIconSuccess" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
							<path d="M4.3 8.2 6.9 10.6 11.7 5.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</span>
					<span class="text-danger <?= $showErrorModal ? '' : 'd-none' ?>" id="resultIconError" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
							<path d="M8 4.7V8.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
							<circle cx="8" cy="11.2" r="0.8" fill="currentColor"/>
						</svg>
					</span>
					<span id="createStudentResultModalTitle"><?= e($showSuccessModal ? 'Success' : ($showErrorModal ? 'Error' : 'Result')) ?></span>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p class="mb-0" id="createStudentResultModalMessage"><?= e($message) ?></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn <?= $showSuccessModal ? 'btn-success' : ($showErrorModal ? 'btn-danger' : 'btn-primary') ?>" id="createStudentResultModalButton" data-bs-dismiss="modal">OK</button>
			</div>
		</div>
	</div>
</div>

<div class="card-soft p-3 p-md-4 mb-3">
	<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
		<div>
			<h2 class="h5 mb-1">Add New Student</h2>
			<p class="text-muted mb-0">Fill in the student details below to create a new account.</p>
		</div>
		<span class="admin-kbd">Required fields</span>
	</div>
</div>

<form method="POST" class="row g-3 needs-validation" id="createStudentForm" novalidate>
	<div class="col-md-6">
		<label class="form-label" for="name">Name</label>
		<input class="form-control<?= isset($fieldErrors['name']) ? ' is-invalid' : '' ?>" id="name" name="name" placeholder="Student full name" value="<?= e($form['name']) ?>" required minlength="3" maxlength="100" autocomplete="name">
		<div class="invalid-feedback"><?= e($fieldErrors['name'] ?? 'Please provide a valid full name.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="matricNo">Matric No</label>
		<input class="form-control<?= isset($fieldErrors['matric_no']) ? ' is-invalid' : '' ?>" id="matricNo" name="matric_no" placeholder="e.g. A22CS1234" value="<?= e($form['matric_no']) ?>" required minlength="3" maxlength="30" pattern="[A-Za-z0-9\-/]{3,30}" autocomplete="off">
		<div class="form-text">Allowed: letters, numbers, -, /</div>
		<div class="invalid-feedback"><?= e($fieldErrors['matric_no'] ?? 'Please provide a valid matric number.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="faculty">Faculty</label>
		<input class="form-control<?= isset($fieldErrors['faculty']) ? ' is-invalid' : '' ?>" id="faculty" name="faculty" placeholder="Faculty name" value="<?= e($form['faculty']) ?>" required minlength="2" maxlength="100">
		<div class="invalid-feedback"><?= e($fieldErrors['faculty'] ?? 'Faculty must be between 2 and 100 characters.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="course">Course</label>
		<input class="form-control<?= isset($fieldErrors['course']) ? ' is-invalid' : '' ?>" id="course" name="course" placeholder="Course name" value="<?= e($form['course']) ?>" required minlength="2" maxlength="100">
		<div class="invalid-feedback"><?= e($fieldErrors['course'] ?? 'Course must be between 2 and 100 characters.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="gender">Gender</label>
		<select class="form-select<?= isset($fieldErrors['gender']) ? ' is-invalid' : '' ?>" id="gender" name="gender" required>
			<option value="">Select</option>
			<option value="male" <?= $form['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
			<option value="female" <?= $form['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
			<option value="other" <?= $form['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
		</select>
		<div class="invalid-feedback"><?= e($fieldErrors['gender'] ?? 'Please select a valid gender.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="phone">Phone</label>
		<input class="form-control<?= isset($fieldErrors['phone']) ? ' is-invalid' : '' ?>" id="phone" name="phone" placeholder="Phone number" value="<?= e($form['phone']) ?>" required minlength="7" maxlength="20" pattern="[0-9+\-\s]{7,20}" autocomplete="tel">
		<div class="form-text">Example: +60 12-345 6789</div>
		<div class="invalid-feedback"><?= e($fieldErrors['phone'] ?? 'Please provide a valid phone number.') ?></div>
	</div>
	<div class="col-12">
		<label class="form-label" for="address">Address</label>
		<textarea class="form-control<?= isset($fieldErrors['address']) ? ' is-invalid' : '' ?>" id="address" name="address" rows="2" placeholder="Full address" required minlength="5" maxlength="500"><?= e($form['address']) ?></textarea>
		<div class="invalid-feedback"><?= e($fieldErrors['address'] ?? 'Address must be between 5 and 500 characters.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="email">Email</label>
		<input class="form-control<?= isset($fieldErrors['email']) ? ' is-invalid' : '' ?>" id="email" type="email" name="email" placeholder="student@email.com" value="<?= e($form['email']) ?>" required maxlength="100" autocomplete="email">
		<div class="invalid-feedback"><?= e($fieldErrors['email'] ?? 'Please provide a valid email address.') ?></div>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="createStudentPassword">Password</label>
		<div class="input-group">
			<input class="form-control<?= isset($fieldErrors['password']) ? ' is-invalid' : '' ?>" type="password" id="createStudentPassword" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
			<button class="btn btn-outline-secondary" type="button" id="toggleCreatePassword">Show</button>
			<div class="invalid-feedback"><?= e($fieldErrors['password'] ?? 'Password must be 8-72 characters and include letters and numbers.') ?></div>
		</div>
		<small class="text-muted">Use at least 8 characters with letters and numbers.</small>
	</div>
	<div class="col-md-6">
		<label class="form-label" for="confirmPassword">Confirm Password</label>
		<input class="form-control<?= isset($fieldErrors['confirm_password']) ? ' is-invalid' : '' ?>" type="password" id="confirmPassword" name="confirm_password" required minlength="8" maxlength="72" autocomplete="new-password">
		<div class="invalid-feedback"><?= e($fieldErrors['confirm_password'] ?? 'Please confirm the password.') ?></div>
	</div>
	<div class="col-12 d-flex gap-2 flex-wrap">
		<button class="btn btn-primary" type="submit" name="create_student">Create Student</button>
		<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">Back to Student List</a>
	</div>
</form>

<script>
	(function () {
		// Ambil element form, modal dan button
		const form = document.getElementById('createStudentForm');
		const btn = document.getElementById('toggleCreatePassword');
		const input = document.getElementById('createStudentPassword');
		const confirmInput = document.getElementById('confirmPassword');
		const modalElement = document.getElementById('createStudentResultModal');
		const modalHeader = document.getElementById('createStudentResultModalHeader');
		const modalTitle = document.getElementById('createStudentResultModalTitle');
		const modalMessage = document.getElementById('createStudentResultModalMessage');
		const modalButton = document.getElementById('createStudentResultModalButton');
		const successIcon = document.getElementById('resultIconSuccess');
		const errorIcon = document.getElementById('resultIconError');

		// Function untuk buka modal result
		function showResultModal(type, message) {
			if (!modalElement || typeof bootstrap === 'undefined') {
				return;
			}

			const isSuccess = type === 'success';
			if (modalHeader) {
				modalHeader.classList.remove('bg-success-subtle', 'bg-danger-subtle');
				modalHeader.classList.add(isSuccess ? 'bg-success-subtle' : 'bg-danger-subtle');
			}
			if (modalTitle) {
				modalTitle.textContent = isSuccess ? 'Success' : 'Error';
			}
			if (modalMessage) {
				modalMessage.textContent = message || (isSuccess ? 'Student created successfully.' : 'Failed to create student.');
			}
			if (modalButton) {
				modalButton.classList.remove('btn-primary', 'btn-success', 'btn-danger');
				modalButton.classList.add(isSuccess ? 'btn-success' : 'btn-danger');
			}
			if (successIcon) {
				successIcon.classList.toggle('d-none', !isSuccess);
			}
			if (errorIcon) {
				errorIcon.classList.toggle('d-none', isSuccess);
			}

			new bootstrap.Modal(modalElement).show();
		}

		// Tukar paparan password show atau hide
		if (btn && input) {
			btn.addEventListener('click', function () {
				const hidden = input.type === 'password';
				input.type = hidden ? 'text' : 'password';
				btn.textContent = hidden ? 'Hide' : 'Show';
			});
		}

		if (form) {
			// Semak validation sebelum submit biasa ke PHP
			form.addEventListener('submit', function (event) {
				if (confirmInput && input && confirmInput.value !== input.value) {
					confirmInput.setCustomValidity('Password confirmation does not match.');
				} else if (confirmInput) {
					confirmInput.setCustomValidity('');
				}

				if (!form.checkValidity()) {
					event.preventDefault();
					event.stopPropagation();
					form.classList.add('was-validated');
					return;
				}

				form.classList.add('was-validated');
			});
		}

		// Pastikan confirm password sentiasa sama dengan password
		if (confirmInput && input) {
			confirmInput.addEventListener('input', function () {
				if (confirmInput.value !== input.value) {
					confirmInput.setCustomValidity('Password confirmation does not match.');
				} else {
					confirmInput.setCustomValidity('');
				}
			});

			input.addEventListener('input', function () {
				if (confirmInput.value !== '' && confirmInput.value !== input.value) {
					confirmInput.setCustomValidity('Password confirmation does not match.');
				} else {
					confirmInput.setCustomValidity('');
				}
			});
		}

		// Buka modal semula selepas page reload jika ada result
		window.addEventListener('load', function () {
			if (!modalElement || typeof bootstrap === 'undefined') {
				return;
			}

			const initialType = modalElement.getAttribute('data-initial-type');
			if (initialType === 'success') {
				showResultModal('success', modalMessage ? modalMessage.textContent : 'Student created successfully.');
			} else if (initialType === 'danger') {
				showResultModal('danger', modalMessage ? modalMessage.textContent : 'Please fix the highlighted fields and try again.');
			}
		});
	})();
</script>

<?php include __DIR__ . '/../../admin/admin_footer.php'; ?>

