<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../../config/db_connection.php';
require_role('admin');

// Ambil id student dari URL
$idRaw = $_GET['id'] ?? '';
if (!ctype_digit((string) $idRaw) || (int) $idRaw <= 0) {
	redirect_to('/users/admin/admin_student_list.php');
}
$studentId = (int) $idRaw;

// Query untuk ambil data student yang ingin diedit
$load = $conn->prepare("SELECT id, name, matric_no, faculty, course, gender, address, phone, email, deleted_at FROM users WHERE id = ? AND role='student' LIMIT 1");
$load->bind_param('i', $studentId);
$load->execute();
$student = $load->get_result()->fetch_assoc();
if (!$student) {
	redirect_to('/users/admin/admin_student_list.php');
}

$message = '';
$messageType = '';

// Proses form edit student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student'])) {
	$name = trim($_POST['name'] ?? '');
	$matricNo = trim($_POST['matric_no'] ?? '');
	$faculty = trim($_POST['faculty'] ?? '');
	$course = trim($_POST['course'] ?? '');
	$gender = normalize_gender($_POST['gender'] ?? '');
	$address = trim($_POST['address'] ?? '');
	$phone = trim($_POST['phone'] ?? '');
	$email = trim($_POST['email'] ?? '');

	// Validation asas untuk input form
	if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
		$message = 'Name must be between 3 and 100 characters.';
		$messageType = 'danger';
	} elseif (!preg_match('/^[A-Za-z0-9\-\/]{3,30}$/', $matricNo)) {
		$message = 'Invalid matric number.';
		$messageType = 'danger';
	} elseif ($gender === '') {
		$message = 'Invalid gender.';
		$messageType = 'danger';
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$message = 'Invalid email address.';
		$messageType = 'danger';
	} else {
		// Query untuk update data student
		$upd = $conn->prepare("UPDATE users SET name=?, matric_no=?, faculty=?, course=?, gender=?, address=?, phone=?, email=? WHERE id=? AND role='student'");
		try {
			$upd->bind_param('ssssssssi', $name, $matricNo, $faculty, $course, $gender, $address, $phone, $email, $studentId);
			$upd->execute();
			$message = 'Student updated successfully.';
			$messageType = 'success';

			// Update semula data dalam variable untuk paparan form
			$student['name'] = $name;
			$student['matric_no'] = $matricNo;
			$student['faculty'] = $faculty;
			$student['course'] = $course;
			$student['gender'] = $gender;
			$student['address'] = $address;
			$student['phone'] = $phone;
			$student['email'] = $email;
		} catch (mysqli_sql_exception $ex) {
			$messageType = 'danger';
			if ((int) $ex->getCode() === 1062) {
				$message = 'Matric number or email already exists.';
			} else {
				$message = 'Failed to update student.';
			}
		}
	}
}

// Tajuk halaman admin
$adminPageTitle = 'Edit Student';
include __DIR__ . '/../../admin/admin_header.php';
?>

<?php if ($message !== ''): ?>
	<div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div>
<?php endif; ?>

<div class="card-soft p-3 p-md-4 mb-3">
	<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
		<div>
			<h2 class="h5 mb-1">Edit Student Information</h2>
			<p class="text-muted mb-0">Update the selected student's profile details and save changes.</p>
		</div>
		<span class="admin-kbd">ID: <?= (int) $student['id'] ?></span>
	</div>
</div>

<form method="POST" class="row g-3" novalidate>
	<div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" placeholder="Student full name" value="<?= e((string) $student['name']) ?>" required></div>
	<div class="col-md-6"><label class="form-label">Matric No</label><input class="form-control" name="matric_no" placeholder="Matric number" value="<?= e((string) $student['matric_no']) ?>" required></div>
	<div class="col-md-6"><label class="form-label">Faculty</label><input class="form-control" name="faculty" placeholder="Faculty name" value="<?= e((string) $student['faculty']) ?>" required></div>
	<div class="col-md-6"><label class="form-label">Course</label><input class="form-control" name="course" placeholder="Course name" value="<?= e((string) $student['course']) ?>" required></div>
	<div class="col-md-6"><label class="form-label">Gender</label><select class="form-select" name="gender" required><option value="male" <?= $student['gender'] === 'male' ? 'selected' : '' ?>>Male</option><option value="female" <?= $student['gender'] === 'female' ? 'selected' : '' ?>>Female</option><option value="other" <?= $student['gender'] === 'other' ? 'selected' : '' ?>>Other</option></select></div>
	<div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" placeholder="Phone number" value="<?= e((string) $student['phone']) ?>" required></div>
	<div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address" rows="2" placeholder="Student address" required><?= e((string) $student['address']) ?></textarea></div>
	<div class="col-12"><label class="form-label">Email</label><input class="form-control" type="email" name="email" placeholder="student@email.com" value="<?= e((string) $student['email']) ?>" required></div>
	<div class="col-12 d-flex gap-2 flex-wrap">
		<button class="btn btn-primary" type="submit" name="update_student">Save Changes</button>
		<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">Back to Student List</a>
	</div>
</form>

<?php include __DIR__ . '/../../admin/admin_footer.php'; ?>

