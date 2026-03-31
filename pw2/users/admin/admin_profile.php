<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../config/db_connection.php';
require_role('admin');

// Variable asas untuk page ini
$userId = current_user_id();
$message = '';
$messageType = '';
$maxUploadSizeBytes = 2 * 1024 * 1024;
$role = 'admin';

// Function untuk folder upload gambar admin
function admin_profile_upload_dir()
{
	return __DIR__ . '/../../uploads/admin';
}

// Function untuk semak path gambar lama selamat
function is_admin_profile_image_path($path)
{
	return preg_match('/^(assets\/uploads\/admin|uploads\/admin)\/[A-Za-z0-9._-]+$/', $path) === 1;
}

// Function untuk mesej upload error
function admin_profile_upload_error_message($errorCode)
{
	if ($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE) {
		return 'Image is too large. Please upload a file under the server upload limit.';
	}

	if ($errorCode === UPLOAD_ERR_PARTIAL) {
		return 'Image upload was interrupted. Please try again.';
	}

	if ($errorCode === UPLOAD_ERR_NO_TMP_DIR) {
		return 'Server temporary upload folder is missing.';
	}

	if ($errorCode === UPLOAD_ERR_CANT_WRITE) {
		return 'Server failed to write uploaded file.';
	}

	if ($errorCode === UPLOAD_ERR_EXTENSION) {
		return 'Image upload was blocked by a server extension.';
	}

	return 'Failed to upload image. Please try again.';
}

// Semak sama ada column profile_image sudah ada atau belum
$hasProfileImageColumn = false;
try {
	$columnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
	if ($columnCheck->num_rows > 0) {
		$hasProfileImageColumn = true;
	} else {
		$conn->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER email");
		$hasProfileImageColumn = true;
	}
} catch (mysqli_sql_exception $ex) {
	$hasProfileImageColumn = false;
	$message = 'Profile image feature is not available right now. Please run latest schema migration.';
	$messageType = 'warning';
}

// Query untuk ambil data profile admin
$profileSql = "SELECT id, name, email, role, matric_no, faculty, course, gender, address, phone, password, created_at, updated_at FROM users WHERE id = ? AND role = ? AND deleted_at IS NULL LIMIT 1";
if ($hasProfileImageColumn) {
	$profileSql = "SELECT id, name, email, role, matric_no, faculty, course, gender, address, phone, profile_image, password, created_at, updated_at FROM users WHERE id = ? AND role = ? AND deleted_at IS NULL LIMIT 1";
}

$stmt = $conn->prepare($profileSql);
$stmt->bind_param('is', $userId, $role);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

// Jika profile tiada, logout terus
if (!$profile) {
	redirect_to('/auth/logout.php');
}

if (!isset($profile['profile_image'])) {
	$profile['profile_image'] = '';
}

// Proses form update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
		$message = 'Upload failed because the request is too large for server settings (post_max_size/upload_max_filesize). Please use a smaller image.';
		$messageType = 'danger';
	} else {
		// Ambil data dari form
		$name = trim((string) ($_POST['name'] ?? ''));
		$email = trim((string) ($_POST['email'] ?? ''));
		$phone = trim((string) ($_POST['phone'] ?? ''));
		$address = trim((string) ($_POST['address'] ?? ''));
		$currentPassword = (string) ($_POST['current_password'] ?? '');
		$newPassword = (string) ($_POST['new_password'] ?? '');
		$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

		// Semak sama ada admin mahu tukar password atau tidak
		$wantsPasswordChange = false;
		if ($currentPassword !== '' || $newPassword !== '' || $confirmPassword !== '') {
			$wantsPasswordChange = true;
		}

		// Simpan semula input ke dalam variable profile
		$profile['name'] = $name;
		$profile['email'] = $email;
		$profile['phone'] = $phone;
		$profile['address'] = $address;

		// Validation asas
		if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
			$message = 'Name must be between 3 and 100 characters.';
			$messageType = 'danger';
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
			$message = 'Please provide a valid email address.';
			$messageType = 'danger';
		} elseif (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
			$message = 'Please provide a valid phone number.';
			$messageType = 'danger';
		} elseif (mb_strlen($address) < 5 || mb_strlen($address) > 500) {
			$message = 'Address must be between 5 and 500 characters.';
			$messageType = 'danger';
		} elseif ($wantsPasswordChange && ($currentPassword === '' || $newPassword === '' || $confirmPassword === '')) {
			$message = 'To change password, fill in current, new, and confirm password fields.';
			$messageType = 'danger';
		} elseif ($wantsPasswordChange && !password_verify($currentPassword, (string) $profile['password'])) {
			$message = 'Current password is incorrect.';
			$messageType = 'danger';
		} elseif ($wantsPasswordChange && (mb_strlen($newPassword) < 8 || mb_strlen($newPassword) > 72)) {
			$message = 'New password must be between 8 and 72 characters.';
			$messageType = 'danger';
		} elseif ($wantsPasswordChange && $newPassword !== $confirmPassword) {
			$message = 'New password and confirm password do not match.';
			$messageType = 'danger';
		}

		// Variable untuk upload gambar
		$newProfileImagePath = (string) $profile['profile_image'];
		$oldProfileImagePath = (string) $profile['profile_image'];
		$uploadedFilePath = '';

		// Proses upload gambar profile
		if ($message === '' && $hasProfileImageColumn && isset($_FILES['profile_image'])) {
			$fileError = (int) ($_FILES['profile_image']['error'] ?? UPLOAD_ERR_NO_FILE);

			if ($fileError !== UPLOAD_ERR_NO_FILE) {
				if ($fileError !== UPLOAD_ERR_OK) {
					$message = admin_profile_upload_error_message($fileError);
					$messageType = 'danger';
				} else {
					$tmpPath = (string) ($_FILES['profile_image']['tmp_name'] ?? '');
					$fileSize = (int) ($_FILES['profile_image']['size'] ?? 0);
					$extension = '';

					if (!is_uploaded_file($tmpPath)) {
						$message = 'Invalid uploaded file.';
						$messageType = 'danger';
					} elseif ($fileSize <= 0 || $fileSize > $maxUploadSizeBytes) {
						$message = 'Profile picture must be an image up to 2MB.';
						$messageType = 'danger';
					} else {
						$finfo = new finfo(FILEINFO_MIME_TYPE);
						$mime = (string) $finfo->file($tmpPath);

						if ($mime === 'image/jpeg') {
							$extension = 'jpg';
						} elseif ($mime === 'image/png') {
							$extension = 'png';
						} elseif ($mime === 'image/webp') {
							$extension = 'webp';
						} else {
							$message = 'Only JPG, PNG, or WEBP images are allowed.';
							$messageType = 'danger';
						}
					}

					if ($message === '') {
						$uploadDir = admin_profile_upload_dir();

						if (!is_dir($uploadDir)) {
							if (!@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
								$message = 'Upload folder is not available. Please contact admin to set write permission.';
								$messageType = 'danger';
							}
						}

						if ($message === '' && !is_writable($uploadDir)) {
							$message = 'Upload folder is not writable. Please contact admin to set write permission.';
							$messageType = 'danger';
						}

						if ($message === '') {
							$filename = 'admin_' . $userId . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
							$targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

							if (!move_uploaded_file($tmpPath, $targetPath)) {
								$message = 'Could not save profile image. Please try again.';
								$messageType = 'danger';
							} else {
								$newProfileImagePath = 'uploads/admin/' . $filename;
								$uploadedFilePath = $targetPath;
								$profile['profile_image'] = $newProfileImagePath;
							}
						}
					}
				}
			}
		}

		// Simpan perubahan ke database
		if ($message === '') {
			try {
				if ($hasProfileImageColumn && $wantsPasswordChange) {
					$newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
					$sql = "UPDATE users SET name = ?, email = ?, phone = ?, address = ?, profile_image = ?, password = ? WHERE id = ? AND role = 'admin'";
					$update = $conn->prepare($sql);
					$update->bind_param('ssssssi', $name, $email, $phone, $address, $newProfileImagePath, $newPasswordHash, $userId);
					$update->execute();
				} elseif ($hasProfileImageColumn) {
					$sql = "UPDATE users SET name = ?, email = ?, phone = ?, address = ?, profile_image = ? WHERE id = ? AND role = 'admin'";
					$update = $conn->prepare($sql);
					$update->bind_param('sssssi', $name, $email, $phone, $address, $newProfileImagePath, $userId);
					$update->execute();
				} elseif ($wantsPasswordChange) {
					$newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
					$sql = "UPDATE users SET name = ?, email = ?, phone = ?, address = ?, password = ? WHERE id = ? AND role = 'admin'";
					$update = $conn->prepare($sql);
					$update->bind_param('sssssi', $name, $email, $phone, $address, $newPasswordHash, $userId);
					$update->execute();
				} else {
					$sql = "UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ? AND role = 'admin'";
					$update = $conn->prepare($sql);
					$update->bind_param('ssssi', $name, $email, $phone, $address, $userId);
					$update->execute();
				}

				// Padam gambar lama jika ada gambar baru
				if ($uploadedFilePath !== '' && $oldProfileImagePath !== '' && $oldProfileImagePath !== $newProfileImagePath) {
					if (is_admin_profile_image_path($oldProfileImagePath)) {
						$oldAbsPath = __DIR__ . '/../../' . $oldProfileImagePath;
						if (is_file($oldAbsPath)) {
							@unlink($oldAbsPath);
						}
					}
				}

				$message = 'Profile updated successfully.';
				$messageType = 'success';
			} catch (mysqli_sql_exception $ex) {
				if ($uploadedFilePath !== '' && is_file($uploadedFilePath)) {
					@unlink($uploadedFilePath);
				}

				$messageType = 'danger';
				if ((int) $ex->getCode() === 1062) {
					$message = 'Email already exists. Please use a different email.';
				} else {
					$message = 'Failed to update profile.';
				}
			}

			// Ambil semula data terbaru dari database
			$refreshStmt = $conn->prepare($profileSql);
			$refreshStmt->bind_param('is', $userId, $role);
			$refreshStmt->execute();
			$profile = $refreshStmt->get_result()->fetch_assoc() ?: $profile;

			if (!isset($profile['profile_image'])) {
				$profile['profile_image'] = '';
			}
		}
	}
}

// Tajuk halaman admin
$adminPageTitle = 'Profile Settings';
include __DIR__ . '/../../includes/admin/admin_header.php';
?>

<link rel="stylesheet" href="<?= e(app_url('/css/admin/admin_profile.css')) ?>">

<?php if ($message !== ''): ?>
	<div class="alert alert-<?= e($messageType) ?>" data-persist="true"><?= e($message) ?></div>
<?php endif; ?>

<div class="profile-hero p-3 p-md-4 mb-3">
	<div class="d-flex justify-content-between align-items-start align-items-md-center gap-3 flex-wrap">
		<div>
			<h2 class="h5 mb-1">Admin Profile Settings</h2>
			<p class="text-muted mb-0">Update your account details and keep your profile image current.</p>
		</div>
		<span class="admin-kbd">Admin Account</span>
	</div>
</div>

<form method="POST" enctype="multipart/form-data" class="row g-3" novalidate>
	<input type="hidden" name="update_profile" value="1">
	<div class="col-12 col-xl-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="text-center mb-3">
				<?php if ((string) ($profile['profile_image'] ?? '') !== ''): ?>
					<img id="profilePreview" class="profile-avatar-lg" src="<?= e(app_url('/' . ltrim((string) $profile['profile_image'], '/'))) ?>" alt="Admin profile image">
				<?php else: ?>
					<div id="profilePreviewFallback" class="profile-avatar-lg"><?= e(strtoupper(substr((string) $profile['name'], 0, 1))) ?></div>
					<img id="profilePreview" class="profile-avatar-lg d-none" src="" alt="Admin profile image preview">
				<?php endif; ?>
			</div>

			<div class="mb-3">
				<label class="form-label fw-semibold" for="profileImageInput">Profile Picture</label>
				<input class="form-control" type="file" id="profileImageInput" name="profile_image" accept="image/png,image/jpeg,image/webp">
				<small class="text-muted">JPG, PNG, or WEBP. Maximum 2MB.</small>
			</div>

			<div class="profile-section p-3">
				<div class="mb-2">
					<div class="profile-meta-label">Role</div>
					<div class="profile-meta-value text-uppercase"><?= e((string) $profile['role']) ?></div>
				</div>
				<div class="mb-2">
					<div class="profile-meta-label">Member Since</div>
					<div class="profile-meta-value"><?= e((string) $profile['created_at']) ?></div>
				</div>
				<div>
					<div class="profile-meta-label">Last Updated</div>
					<div class="profile-meta-value"><?= e((string) $profile['updated_at']) ?></div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-xl-8">
		<div class="card-soft p-3 p-md-4 mb-3">
			<h3 class="h6 mb-3">Account Information</h3>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label" for="name">Full Name</label>
					<input class="form-control" id="name" type="text" name="name" value="<?= e((string) $profile['name']) ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="email">Email</label>
					<input class="form-control" id="email" type="email" name="email" value="<?= e((string) $profile['email']) ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="phone">Phone</label>
					<input class="form-control" id="phone" type="text" name="phone" value="<?= e((string) $profile['phone']) ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="matricNo">Matric No</label>
					<input class="form-control" id="matricNo" type="text" value="<?= e((string) $profile['matric_no']) ?>" readonly>
				</div>
				<div class="col-12">
					<label class="form-label" for="address">Address</label>
					<textarea class="form-control" id="address" name="address" rows="2" required><?= e((string) $profile['address']) ?></textarea>
				</div>
			</div>
		</div>

		<div class="card-soft p-3 p-md-4">
			<h3 class="h6 mb-3">Security (Optional)</h3>
			<p class="text-muted small mb-3">Leave password fields empty if you do not want to change your password.</p>
			<div class="row g-3">
				<div class="col-md-4">
					<label class="form-label" for="currentPassword">Current Password</label>
					<input class="form-control" id="currentPassword" type="password" name="current_password" autocomplete="current-password">
				</div>
				<div class="col-md-4">
					<label class="form-label" for="newPassword">New Password</label>
					<input class="form-control" id="newPassword" type="password" name="new_password" autocomplete="new-password">
				</div>
				<div class="col-md-4">
					<label class="form-label" for="confirmPassword">Confirm New Password</label>
					<input class="form-control" id="confirmPassword" type="password" name="confirm_password" autocomplete="new-password">
				</div>
			</div>
		</div>

		<div class="d-flex gap-2 mt-3">
			<button class="btn btn-primary" type="submit">Save Profile Changes</button>
			<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">Back to Dashboard</a>
		</div>
	</div>
</form>

<script>
	(function () {
		// Preview selected profile image before upload.
		const fileInput = document.getElementById('profileImageInput');
		const previewImage = document.getElementById('profilePreview');
		const fallback = document.getElementById('profilePreviewFallback');
		if (!fileInput || !previewImage) {
			return;
		}

		fileInput.addEventListener('change', function () {
			const selectedFile = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
			// Skip preview update when no file is selected.
			if (!selectedFile) {
				return;
			}
			const previewUrl = URL.createObjectURL(selectedFile);
			previewImage.src = previewUrl;
			previewImage.classList.remove('d-none');
			if (fallback) {
				fallback.classList.add('d-none');
			}
		});
	})();
</script>

<?php include __DIR__ . '/../../includes/admin/admin_footer.php'; ?>
