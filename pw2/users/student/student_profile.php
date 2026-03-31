<?php
// Muat fail sambungan database dan semak role student
require_once __DIR__ . '/../../config/db_connection.php';
require_role('student');

// Variable asas untuk page ini
$userId = current_user_id();
$message = '';
$messageType = '';
$maxUploadSizeBytes = 2 * 1024 * 1024;

// Function untuk folder upload student
function student_profile_upload_dir()
{
	return __DIR__ . '/../../uploads/student';
}

// Function untuk semak path gambar lama selamat
function is_student_profile_image_path($path)
{
	return preg_match('/^uploads\/student\/[A-Za-z0-9._-]+$/', $path) === 1;
}

// Function untuk mesej upload error
function student_profile_upload_error_message($errorCode)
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

// Query untuk ambil data profile student
$profileSql = "SELECT name, matric_no, faculty, course, gender, address, phone, email, profile_image FROM users WHERE id = ? AND role='student' AND deleted_at IS NULL LIMIT 1";
$profileStmt = $conn->prepare($profileSql);
$profileStmt->bind_param('i', $userId);
$profileStmt->execute();
$profile = $profileStmt->get_result()->fetch_assoc();

// Jika tiada data, logout terus
if (!$profile) {
	redirect_to('/auth/logout.php');
}

// Proses form update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
		$message = 'Upload failed because the request is too large for server settings (post_max_size/upload_max_filesize). Please use a smaller image.';
		$messageType = 'danger';
	} else {
		// Ambil data dari form
		$name = trim((string) ($_POST['name'] ?? ''));
		$matricNo = trim((string) ($_POST['matric_no'] ?? ''));
		$faculty = trim((string) ($_POST['faculty'] ?? ''));
		$course = trim((string) ($_POST['course'] ?? ''));
		$gender = normalize_gender($_POST['gender'] ?? '');
		$address = trim((string) ($_POST['address'] ?? ''));
		$phone = trim((string) ($_POST['phone'] ?? ''));
		$email = trim((string) ($_POST['email'] ?? ''));

		// Simpan semula input jika ada error
		$profile['name'] = $name;
		$profile['matric_no'] = $matricNo;
		$profile['faculty'] = $faculty;
		$profile['course'] = $course;
		$profile['gender'] = $gender;
		$profile['address'] = $address;
		$profile['phone'] = $phone;
		$profile['email'] = $email;

		// Validation asas
		if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
			$message = 'Name must be between 3 and 100 characters.';
			$messageType = 'danger';
		} elseif (!preg_match('/^[A-Za-z0-9\-\/]{3,30}$/', $matricNo)) {
			$message = 'Please enter a valid matric number.';
			$messageType = 'danger';
		} elseif (mb_strlen($faculty) < 2 || mb_strlen($faculty) > 100 || mb_strlen($course) < 2 || mb_strlen($course) > 100) {
			$message = 'Faculty and course must be between 2 and 100 characters.';
			$messageType = 'danger';
		} elseif ($gender === '') {
			$message = 'Please select a valid gender.';
			$messageType = 'danger';
		} elseif (mb_strlen($address) < 5 || mb_strlen($address) > 500) {
			$message = 'Address must be between 5 and 500 characters.';
			$messageType = 'danger';
		} elseif (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
			$message = 'Please enter a valid phone number.';
			$messageType = 'danger';
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
			$message = 'Please enter a valid email address.';
			$messageType = 'danger';
		}

		// Variable untuk upload gambar
		$newProfileImagePath = isset($profile['profile_image']) ? (string) $profile['profile_image'] : '';
		$oldProfileImagePath = isset($profile['profile_image']) ? (string) $profile['profile_image'] : '';
		$uploadedFilePath = '';

		// Proses upload gambar baru
		if ($message === '' && isset($_FILES['profile_image'])) {
			$fileError = (int) ($_FILES['profile_image']['error'] ?? UPLOAD_ERR_NO_FILE);

			if ($fileError !== UPLOAD_ERR_NO_FILE) {
				if ($fileError !== UPLOAD_ERR_OK) {
					$message = student_profile_upload_error_message($fileError);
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
						$uploadDir = student_profile_upload_dir();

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
							$filename = 'student_' . $userId . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
							$targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

							if (!move_uploaded_file($tmpPath, $targetPath)) {
								$message = 'Could not save profile image. Please try again.';
								$messageType = 'danger';
							} else {
								$newProfileImagePath = 'uploads/student/' . $filename;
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
			$sql = "UPDATE users SET name=?, matric_no=?, faculty=?, course=?, gender=?, address=?, phone=?, email=?, profile_image=? WHERE id=? AND role='student'";
			$update = $conn->prepare($sql);

			try {
				$update->bind_param('sssssssssi', $name, $matricNo, $faculty, $course, $gender, $address, $phone, $email, $newProfileImagePath, $userId);
				$update->execute();

				// Padam gambar lama jika ada gambar baru
				if ($uploadedFilePath !== '' && $oldProfileImagePath !== '' && $oldProfileImagePath !== $newProfileImagePath) {
					if (is_student_profile_image_path($oldProfileImagePath)) {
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
					$errorText = strtolower($ex->getMessage());
					if (strpos($errorText, 'matric_no') !== false) {
						$message = 'Matric number already exists.';
					} else {
						$message = 'Email already exists.';
					}
				} else {
					$message = 'Failed to update profile.';
				}
			}

			// Ambil semula data terbaru dari database
			$reloadStmt = $conn->prepare($profileSql);
			$reloadStmt->bind_param('i', $userId);
			$reloadStmt->execute();
			$profile = $reloadStmt->get_result()->fetch_assoc() ?: $profile;
		}
	}
}

// Tajuk halaman student
$studentPageTitle = 'My Profile';
$studentPageSubtitle = 'Update your personal details, academic information, and profile image with the same interface style used in admin.';
include __DIR__ . '/../../includes/student/student_header.php';
?>

<?php if ($message !== ''): ?>
	<div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>


<div class="row g-3 mb-3">
	<div class="col-lg-8">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted text-uppercase fw-semibold mb-2">Profile Settings</div>
			<h3 class="h5 mb-2">Keep your student information accurate</h3>
			<p class="mb-0 text-muted">Update your contact details, academic information, and profile image so your account stays current.</p>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted text-uppercase fw-semibold mb-2">Quick Tips</div>
			<ul class="mb-0 ps-3 text-muted">
				<li>Use an image under 2MB.</li>
				<li>Keep your phone and email updated.</li>
				<li>Use your real matric number for verification.</li>
			</ul>
		</div>
	</div>
</div>

<form method="POST" class="row g-3" enctype="multipart/form-data" novalidate>
	<input type="hidden" name="update_profile" value="1">
	<div class="col-12">
		<div class="card-soft p-3 p-md-4">
			<label class="form-label">Profile Picture</label>
			<div class="d-flex align-items-center gap-3 flex-wrap">
			<div style="width:68px;height:68px;border-radius:999px;overflow:hidden;border:2px solid #d2e0f2;background:#edf3ff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:#2a4ea2;">
				<?php if (!empty($profile['profile_image'])): ?>
					<img src="<?= e(app_url('/' . ltrim((string) $profile['profile_image'], '/'))) ?>" alt="Profile image" style="width:100%;height:100%;object-fit:cover;display:block;">
				<?php else: ?>
					<?= e(strtoupper(substr((string) $profile['name'], 0, 1))) ?>
				<?php endif; ?>
			</div>
			<div>
				<input class="form-control" type="file" name="profile_image" accept="image/png,image/jpeg,image/webp">
				<small class="text-muted">JPG, PNG, atau WEBP. Maksimum 2MB.</small>
			</div>
			</div>
		</div>
	</div>
	<div class="col-12">
		<div class="card-soft p-3 p-md-4">
			<div class="row g-3">
				<div class="col-md-6"><label class="form-label">Name</label><input class="form-control" type="text" name="name" value="<?= e((string) $profile['name']) ?>" required></div>
				<div class="col-md-6"><label class="form-label">Matric No</label><input class="form-control" type="text" name="matric_no" value="<?= e((string) $profile['matric_no']) ?>" required></div>
				<div class="col-md-6"><label class="form-label">Faculty</label><input class="form-control" type="text" name="faculty" value="<?= e((string) $profile['faculty']) ?>" required></div>
				<div class="col-md-6"><label class="form-label">Course</label><input class="form-control" type="text" name="course" value="<?= e((string) $profile['course']) ?>" required></div>
				<div class="col-md-6">
					<label class="form-label">Gender</label>
					<select class="form-select" name="gender" required>
						<option value="male" <?= $profile['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
						<option value="female" <?= $profile['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
						<option value="other" <?= $profile['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
					</select>
				</div>
				<div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" type="text" name="phone" value="<?= e((string) $profile['phone']) ?>" required></div>
				<div class="col-12"><label class="form-label">Address</label><textarea class="form-control" rows="2" name="address" required><?= e((string) $profile['address']) ?></textarea></div>
				<div class="col-12"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e((string) $profile['email']) ?>" required></div>
			</div>
		</div>
	</div>
	<div class="col-12 d-flex gap-2 flex-wrap">
		<button class="btn btn-primary" type="submit">Save Changes</button>
		<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/student/student_account.php')) ?>">Account Overview</a>
	</div>
</form>

<?php include __DIR__ . '/../../includes/student/student_footer.php'; ?>

