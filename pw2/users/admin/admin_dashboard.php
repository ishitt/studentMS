<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../config/db_connection.php';
require_role('admin');

// Query untuk ringkasan utama dashboard
$totalStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student'")->fetch_assoc()['c'];
$activeStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND deleted_at IS NULL")->fetch_assoc()['c'];
$inactiveStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND deleted_at IS NOT NULL")->fetch_assoc()['c'];
$newToday = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND DATE(created_at) = CURDATE()")->fetch_assoc()['c'];

// Query untuk senarai student yang baru register
$recent = $conn->query("SELECT id, name, matric_no, email, created_at FROM users WHERE role='student' ORDER BY created_at DESC LIMIT 8");

// Tajuk halaman admin
$adminPageTitle = 'Dashboard';
include __DIR__ . '/../../includes/admin/admin_header.php';
?>

<div class="card-soft p-3 p-md-4 mb-4">
	<div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
		<div>
			<h2 class="h4 mb-2">Welcome, Admin</h2>
			<p class="text-muted mb-0">Monitor student accounts and manage core operations from one place.</p>
		</div>
		<a class="btn btn-primary" href="<?= e(app_url('/includes/admin/managment/admin_create_student.php')) ?>">Add Student</a>
	</div>
</div>

<div class="row g-3 mb-4">
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted">Total Students</div>
			<div class="display-6 fw-bold text-primary"><?= $totalStudents ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted">Active Students</div>
			<div class="display-6 fw-bold text-success"><?= $activeStudents ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted">Inactive Students</div>
			<div class="display-6 fw-bold text-danger"><?= $inactiveStudents ?></div>
		</div>
	</div>
	<div class="col-md-6 col-xl-3">
		<div class="card-soft p-3 h-100">
			<div class="small text-muted">Registered Today</div>
			<div class="display-6 fw-bold text-info"><?= $newToday ?></div>
		</div>
	</div>
</div>

<h3 class="h5 mb-3">Quick Navigation</h3>
<div class="row g-3 mb-4">
	<div class="col-md-6 col-xl-4">
		<a class="quick-nav-btn quick-nav-primary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">
			<div>
				<div class="quick-nav-title">Student List</div>
				<div class="quick-nav-desc">View, search, and manage all student records.</div>
			</div>
			<span class="quick-nav-pill" aria-hidden="true">&rarr;</span>
		</a>
	</div>
	<div class="col-md-6 col-xl-4">
		<a class="quick-nav-btn quick-nav-success" href="<?= e(app_url('/includes/admin/managment/admin_create_student.php')) ?>">
			<div>
				<div class="quick-nav-title">Add Student</div>
				<div class="quick-nav-desc">Create a new student account quickly.</div>
			</div>
			<span class="quick-nav-pill" aria-hidden="true">&rarr;</span>
		</a>
	</div>
	<div class="col-md-6 col-xl-4">
		<a class="quick-nav-btn quick-nav-profile" href="<?= e(app_url('/users/admin/admin_profile.php')) ?>">
			<div>
				<div class="quick-nav-title">Profile</div>
				<div class="quick-nav-desc">Review your admin profile information.</div>
			</div>
			<span class="quick-nav-pill" aria-hidden="true">&rarr;</span>
		</a>
	</div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
	<h3 class="h5 mb-0">Recently Registered Students</h3>
	<a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">Open Student List</a>
</div>

<div class="table-responsive">
	<table class="table table-hover align-middle mb-0">
		<thead class="table-light">
			<tr><th>ID</th><th>Name</th><th>Matric No</th><th>Email</th><th>Registered</th></tr>
		</thead>
		<tbody>
		<?php if ($recent->num_rows === 0): ?>
			<tr><td colspan="5" class="text-center text-muted py-4">No student registrations yet.</td></tr>
		<?php else: ?>
			<?php while ($row = $recent->fetch_assoc()): ?>
				<tr>
					<td><?= (int) $row['id'] ?></td>
					<td><?= e((string) $row['name']) ?></td>
					<td><?= e((string) $row['matric_no']) ?></td>
					<td><?= e((string) $row['email']) ?></td>
					<td><?= e((string) $row['created_at']) ?></td>
				</tr>
			<?php endwhile; ?>
		<?php endif; ?>
		</tbody>
	</table>
</div>

<?php include __DIR__ . '/../../includes/admin/admin_footer.php'; ?>

