<?php
// Muat fail sambungan database dan semak role student
require_once __DIR__ . '/../../config/db_connection.php';
require_role('student');

// Query untuk ambil maklumat akaun student
$userId = current_user_id();
$stmt = $conn->prepare("SELECT name, matric_no, faculty, course, gender, address, phone, email, profile_image, created_at, updated_at FROM users WHERE id = ? AND role='student' AND deleted_at IS NULL LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Jika data student tiada, logout terus
if (!$student) {
	redirect_to('/auth/logout.php');
}

// Kira peratus profile yang sudah lengkap
$profileFilled = 0;
$profileFields = ['name', 'matric_no', 'faculty', 'course', 'gender', 'address', 'phone', 'email'];
foreach ($profileFields as $field) {
	if (trim((string) ($student[$field] ?? '')) !== '') {
		$profileFilled++;
	}
}
$profileCompletion = (int) round(($profileFilled / count($profileFields)) * 100);

// Tajuk halaman student
$studentPageTitle = 'Account Overview';
$studentPageSubtitle = 'Review your student identity, contact details, and account timeline in one place.';
include __DIR__ . '/../../includes/student/student_header.php';
?>

<div class="row g-3 mb-3">
	<div class="col-lg-8">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted text-uppercase fw-semibold mb-2">Account Overview</div>
			<h3 class="h5 mb-2">Your student account at a glance</h3>
			<p class="mb-0 text-muted">Review your academic identity, contact information, and account timestamps in one place.</p>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted mb-1">Profile Completion</div>
			<div class="display-6 fw-bold text-primary"><?= $profileCompletion ?>%</div>
			<div class="progress mt-2" role="progressbar" aria-label="Profile completion" aria-valuenow="<?= $profileCompletion ?>" aria-valuemin="0" aria-valuemax="100">
				<div class="progress-bar" style="width: <?= $profileCompletion ?>%"></div>
			</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-lg-4">
		<div class="card-soft p-3 p-md-4 h-100 text-center">
			<div style="width:96px;height:96px;border-radius:999px;overflow:hidden;border:3px solid #d2e0f2;background:#edf3ff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:#2a4ea2;font-size:1.8rem;">
				<?php if (!empty($student['profile_image'])): ?>
					<img src="<?= e(app_url('/' . ltrim((string) $student['profile_image'], '/'))) ?>" alt="Student profile image" style="width:100%;height:100%;object-fit:cover;display:block;">
				<?php else: ?>
					<?= e(strtoupper(substr((string) $student['name'], 0, 1))) ?>
				<?php endif; ?>
			</div>
			<h3 class="h5 mt-3 mb-1"><?= e((string) $student['name']) ?></h3>
			<p class="text-muted mb-0"><?= e((string) $student['email']) ?></p>
		</div>
	</div>
	<div class="col-lg-8">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="row g-3">
				<div class="col-md-6"><div class="small text-muted">Matric No</div><div class="fw-semibold"><?= e((string) $student['matric_no']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Gender</div><div class="fw-semibold text-capitalize"><?= e((string) $student['gender']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Faculty</div><div class="fw-semibold"><?= e((string) $student['faculty']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Course</div><div class="fw-semibold"><?= e((string) $student['course']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Phone</div><div class="fw-semibold"><?= e((string) $student['phone']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Registered</div><div class="fw-semibold"><?= e((string) $student['created_at']) ?></div></div>
				<div class="col-12"><div class="small text-muted">Address</div><div class="fw-semibold"><?= nl2br(e((string) $student['address'])) ?></div></div>
				<div class="col-12"><div class="small text-muted">Last Updated</div><div class="fw-semibold"><?= e((string) $student['updated_at']) ?></div></div>
			</div>
		</div>
	</div>
</div>

<div class="d-flex gap-2 flex-wrap mt-3">
	<a class="btn btn-primary" href="<?= e(app_url('/users/student/student_profile.php')) ?>">Edit Profile</a>
	<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/student/student_help.php')) ?>">Open Help Center</a>
</div>

<?php include __DIR__ . '/../../includes/student/student_footer.php'; ?>