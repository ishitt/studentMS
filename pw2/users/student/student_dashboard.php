<?php
// Muat fail sambungan database dan semak role student
require_once __DIR__ . '/../../config/db_connection.php';
require_role('student');

// Query untuk ambil data student semasa
$userId = current_user_id();
$stmt = $conn->prepare("SELECT name, matric_no, faculty, course, gender, address, phone, email, profile_image, created_at, updated_at FROM users WHERE id = ? AND role='student' AND deleted_at IS NULL LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Jika data student tiada, logout terus
if (!$user) {
	redirect_to('/auth/logout.php');
}

// Tajuk halaman student
$studentPageTitle = 'Dashboard';
$studentPageSubtitle = 'Monitor your student account summary and access the most important actions quickly.';
include __DIR__ . '/../../includes/student/student_header.php';

// Kira peratus profile yang sudah lengkap
$profileFilled = 0;
$profileFields = ['name', 'matric_no', 'faculty', 'course', 'gender', 'address', 'phone', 'email'];
foreach ($profileFields as $field) {
	if (trim((string) ($user[$field] ?? '')) !== '') {
		$profileFilled++;
	}
}
$profileCompletion = (int) round(($profileFilled / count($profileFields)) * 100);
?>


<div class="card-soft p-3 p-md-4 mb-3">
	<div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
		<div>
			<div class="small text-muted text-uppercase fw-semibold mb-2">Welcome Back</div>
			<h3 class="h4 mb-2"><?= e((string) $user['name']) ?></h3>
			<p class="mb-0 text-muted">Use your dashboard to review account information, keep your profile updated, and access student support.</p>
		</div>
		<a class="btn btn-primary" href="<?= e(app_url('/users/student/student_profile.php')) ?>">Update Profile</a>
	</div>
	</div>

<div class="row g-3 mb-3">
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted mb-1">Matric Number</div>
			<div class="h5 mb-0"><?= e((string) $user['matric_no']) ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted mb-1">Faculty</div>
			<div class="h5 mb-0"><?= e((string) $user['faculty']) ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted mb-1">Course</div>
			<div class="h5 mb-0"><?= e((string) $user['course']) ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted mb-1">Profile Completion</div>
			<div class="h5 mb-2"><?= $profileCompletion ?>%</div>
			<div class="progress" role="progressbar" aria-label="Profile completion" aria-valuenow="<?= $profileCompletion ?>" aria-valuemin="0" aria-valuemax="100">
				<div class="progress-bar" style="width: <?= $profileCompletion ?>%"></div>
			</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-lg-7">
		<div class="card-soft p-3 p-md-4 h-100">
			<h3 class="h5 mb-3">Student Summary</h3>
			<div class="row g-3">
				<div class="col-md-6"><div class="small text-muted">Email</div><div class="fw-semibold"><?= e((string) $user['email']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Phone</div><div class="fw-semibold"><?= e((string) $user['phone']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Gender</div><div class="fw-semibold text-capitalize"><?= e((string) $user['gender']) ?></div></div>
				<div class="col-md-6"><div class="small text-muted">Registered</div><div class="fw-semibold"><?= e((string) $user['created_at']) ?></div></div>
				<div class="col-12"><div class="small text-muted">Address</div><div class="fw-semibold"><?= nl2br(e((string) $user['address'])) ?></div></div>
			</div>
		</div>
	</div>
	<div class="col-lg-5">
		<div class="card-soft p-3 p-md-4 h-100">
			<h3 class="h5 mb-3">Quick Access</h3>
			<div class="d-grid gap-2">
				<a class="quick-nav-btn quick-nav-primary" href="<?= e(app_url('/users/student/student_profile.php')) ?>"><span><span class="quick-nav-title d-block">Edit My Profile</span><span class="quick-nav-desc d-block">Update your personal and academic information.</span></span><span class="quick-nav-pill" aria-hidden="true">&rarr;</span></a>
				<a class="quick-nav-btn quick-nav-success" href="<?= e(app_url('/users/student/student_account.php')) ?>"><span><span class="quick-nav-title d-block">Account Overview</span><span class="quick-nav-desc d-block">Review your student identity and account status.</span></span><span class="quick-nav-pill" aria-hidden="true">&rarr;</span></a>
				<a class="quick-nav-btn quick-nav-profile" href="<?= e(app_url('/users/student/student_help.php')) ?>"><span><span class="quick-nav-title d-block">Help Center</span><span class="quick-nav-desc d-block">Open support guidance and contact information.</span></span><span class="quick-nav-pill" aria-hidden="true">&rarr;</span></a>
			</div>
			<div class="small text-muted mt-3">Last updated: <?= e((string) $user['updated_at']) ?></div>
		</div>
	</div>
</div>

<?php include __DIR__ . '/../../includes/student/student_footer.php'; ?>

