<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../config/db_connection.php';
require_role('admin');

// Tambah column is_active jika database lama belum ada
$columnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'is_active'");
if ((int) $columnCheck->num_rows === 0) {
	$conn->query("ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role");
}

// Ambil nilai carian dan filter dari URL
$keyword = trim((string) ($_GET['q'] ?? ''));
$status = strtolower(trim((string) ($_GET['status'] ?? 'active')));
if (!in_array($status, ['active', 'inactive', 'all'], true)) {
	$status = 'active';
}

// Query asas untuk ambil student yang belum delete
$sql = "SELECT id, name, matric_no, faculty, course, email, phone, is_active, created_at
		FROM users
		WHERE role='student' AND deleted_at IS NULL";

$types = '';
$params = [];

// Tambah syarat status jika perlu
if ($status === 'active') {
	$sql .= ' AND is_active = 1';
} elseif ($status === 'inactive') {
	$sql .= ' AND is_active = 0';
}

// Tambah carian keyword jika ada input
if ($keyword !== '') {
	$sql .= ' AND (name LIKE ? OR matric_no LIKE ? OR email LIKE ? OR faculty LIKE ? OR course LIKE ?)';
	$like = '%' . $keyword . '%';
	$types = 'sssss';
	$params = [$like, $like, $like, $like, $like];
}

$sql .= ' ORDER BY created_at DESC';
$stmt = $conn->prepare($sql);
if ($types !== '') {
	$stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$resultCount = (int) $result->num_rows;

// Kiraan untuk kad ringkasan
$totalStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND deleted_at IS NULL")->fetch_assoc()['c'];
$activeStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND deleted_at IS NULL AND is_active = 1")->fetch_assoc()['c'];
$inactiveStudents = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='student' AND deleted_at IS NULL AND is_active = 0")->fetch_assoc()['c'];

// Tajuk halaman admin
$adminPageTitle = 'Student List';
include __DIR__ . '/../../includes/admin/admin_header.php';
?>

<?php // Flash success message from previous action. ?>
<?php if (!empty($_SESSION['flash_success'])): ?>
	<div class="alert alert-success"><?= e((string) $_SESSION['flash_success']) ?></div>
	<?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php // Flash error message from previous action. ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
	<div class="alert alert-danger"><?= e((string) $_SESSION['flash_error']) ?></div>
	<?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="row g-3 mb-4">
	<div class="col-md-4">
		<div class="card-soft p-3">
			<div class="small text-muted">Total Students</div>
			<div class="h2 mb-0 text-primary"><?= $totalStudents ?></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card-soft p-3">
			<div class="small text-muted">Active Students</div>
			<div class="h2 mb-0 text-success"><?= $activeStudents ?></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card-soft p-3">
			<div class="small text-muted">Inactive Students</div>
			<div class="h2 mb-0 text-warning"><?= $inactiveStudents ?></div>
		</div>
	</div>
</div>

<form method="GET" class="card-soft p-3 row g-2 mb-3 align-items-center">
	<!-- Ruang filter untuk query dan status -->
	<div class="col-lg-7">
		<input class="form-control" type="text" name="q" id="studentFilterInput" placeholder="Search by name, matric no, email, faculty, or course" value="<?= e($keyword) ?>" aria-label="Search students">
	</div>
	<div class="col-lg-3">
		<select class="form-select" name="status">
			<option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
			<option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
			<option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All</option>
		</select>
	</div>
	<div class="col-lg-2 d-grid gap-2">
		<button class="btn btn-primary" type="submit">Filter</button>
		<a class="btn btn-outline-secondary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">Reset</a>
	</div>
</form>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
	<p class="mb-0 text-muted">Showing <span class="fw-semibold text-dark" id="resultCount"><?= $resultCount ?></span> student record(s).</p>
	<div class="d-flex align-items-center gap-2">
		<span class="admin-kbd">Tip</span>
		<span class="small text-muted">Deactivate = inactive status, Delete = send to recovery page.</span>
	</div>
</div>

<div class="table-responsive card-soft p-2 p-md-3">
	<table class="table table-hover align-middle mb-0 table-mobile-stack">
		<thead>
			<tr>
				<th>ID</th><th>Name</th><th>Matric No</th><th>Faculty / Course</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th>
			</tr>
		</thead>
		<tbody id="studentsTableBody">
		<?php if ($result->num_rows === 0): ?>
			<tr><td colspan="8" class="text-center text-muted py-4">No students found.</td></tr>
		<?php else: ?>
			<?php // Paparkan setiap row student bersama action button ?>
			<?php while ($row = $result->fetch_assoc()): ?>
				<tr data-student-row>
					<td data-label="ID"><?= (int) $row['id'] ?></td>
					<td data-label="Name"><?= e((string) $row['name']) ?></td>
					<td data-label="Matric No"><?= e((string) $row['matric_no']) ?></td>
					<td data-label="Faculty / Course"><?= e((string) $row['faculty']) ?> / <?= e((string) $row['course']) ?></td>
					<td data-label="Email"><?= e((string) $row['email']) ?></td>
					<td data-label="Phone"><?= e((string) $row['phone']) ?></td>
					<td data-label="Status">
						<?php if ((int) $row['is_active'] === 1): ?>
							<span class="badge text-bg-success">Active</span>
						<?php else: ?>
							<span class="badge text-bg-warning text-dark">Inactive</span>
						<?php endif; ?>
					</td>
					<td class="table-actions" data-label="Action">
						<a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('/includes/admin/managment/admin_edit_student.php?id=' . (int) $row['id'])) ?>" data-bs-toggle="tooltip" data-bs-title="Edit student details">Edit</a>

						<?php // Tukar status active atau inactive ?>
						<?php if ((int) $row['is_active'] === 1): ?>
							<form method="POST" action="<?= e(app_url('/includes/admin/managment/admin_update_student_status.php')) ?>" data-confirm-message="Are you sure you want to perform this action?" data-confirm-title="Confirm Deactivate">
								<input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
								<input type="hidden" name="action" value="set_inactive">
								<button class="btn btn-sm btn-outline-warning" type="submit" data-bs-toggle="tooltip" data-bs-title="Set status to inactive">Deactivate</button>
							</form>
						<?php else: ?>
							<form method="POST" action="<?= e(app_url('/includes/admin/managment/admin_update_student_status.php')) ?>" data-confirm-message="Are you sure you want to perform this action?" data-confirm-title="Confirm Activate">
								<input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
								<input type="hidden" name="action" value="set_active">
								<button class="btn btn-sm btn-outline-success" type="submit" data-bs-toggle="tooltip" data-bs-title="Activate account">Activate</button>
							</form>
						<?php endif; ?>

						<?php // Delete akan pindahkan data ke recovery ?>
						<form method="POST" action="<?= e(app_url('/includes/admin/managment/admin_delete_student.php')) ?>" data-confirm-message="Are you sure you want to perform this action?" data-confirm-title="Confirm Delete (Recovery)">
							<input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
							<button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-title="Move to recovery system">Delete</button>
						</form>
					</td>
				</tr>
			<?php endwhile; ?>
		<?php endif; ?>
		</tbody>
	</table>
</div>

<script>
	(function () {
		// Ambil element penting untuk live search
		const input = document.getElementById('studentFilterInput');
		const tableBody = document.getElementById('studentsTableBody');
		const resultCount = document.getElementById('resultCount');

		// Berhenti jika element tidak dijumpai
		if (!input || !tableBody || !resultCount) {
			return;
		}

		// Simpan semua row student dalam array
		const rows = Array.from(tableBody.querySelectorAll('tr[data-student-row]'));
		if (rows.length === 0) {
			return;
		}

		// Tapis row secara live semasa admin menaip
		input.addEventListener('input', function () {
			const keyword = input.value.toLowerCase().trim();
			let visibleCount = 0;

			rows.forEach(function (row) {
				const text = row.textContent.toLowerCase();
				const visible = keyword === '' || text.includes(keyword);
				row.style.display = visible ? '' : 'none';
				// Keep result counter in sync with visible rows.
				if (visible) {
					visibleCount += 1;
				}
			});

			resultCount.textContent = String(visibleCount);
		});
	})();
</script>

<?php include __DIR__ . '/../../includes/admin/admin_footer.php'; ?>

