<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../config/db_connection.php';
require_role('admin');

// Query untuk data student yang sudah soft delete
$sql = "SELECT id, name, role, deleted_at FROM users WHERE role = 'student' AND deleted_at IS NOT NULL ORDER BY deleted_at DESC";
$result = $conn->query($sql);

// Tajuk halaman admin
$adminPageTitle = 'Recovery Data';
include __DIR__ . '/../../includes/admin/admin_header.php';
?>

<?php // Papar mesej berjaya dari action recovery ?>
<?php if (!empty($_SESSION['flash_success'])): ?>
	<div class="alert alert-success"><?= e((string) $_SESSION['flash_success']) ?></div>
	<?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php // Papar mesej ralat dari action recovery ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
	<div class="alert alert-danger"><?= e((string) $_SESSION['flash_error']) ?></div>
	<?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<div class="card-soft p-3 p-md-4 mb-3">
	<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
		<div>
			<h2 class="h5 mb-1">Deleted Student Recovery</h2>
			<p class="text-muted mb-0">You can restore a student to active status or permanently delete the record.</p>
		</div>
		<a class="btn btn-outline-primary" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">&larr; Back to Student List</a>
	</div>
</div>

<div class="table-responsive card-soft p-2 p-md-3">
	<table class="table table-hover align-middle mb-0 table-mobile-stack">
		<thead>
			<tr>
				<th>Student ID</th>
				<th>Name</th>
				<th>Role</th>
				<th>Deleted Date</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
		<?php if ($result->num_rows === 0): ?>
			<tr>
				<td colspan="5" class="text-center text-muted py-4">No deleted student records found.</td>
			</tr>
		<?php else: ?>
			<?php // Paparkan setiap student dalam recovery list ?>
			<?php while ($row = $result->fetch_assoc()): ?>
				<tr>
					<td data-label="Student ID"><?= (int) $row['id'] ?></td>
					<td data-label="Name"><?= e((string) $row['name']) ?></td>
					<td data-label="Role" class="text-capitalize"><?= e((string) $row['role']) ?></td>
					<td data-label="Deleted Date"><?= e((string) $row['deleted_at']) ?></td>
					<td class="table-actions" data-label="Action">
						<?php // Restore untuk aktifkan semula student ?>
						<form method="POST" action="<?= e(app_url('/includes/admin/managment/admin_recovery_student_info.php')) ?>" data-confirm-message="Are you sure you want to perform this action?" data-confirm-title="Confirm Restore">
							<input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
							<input type="hidden" name="action" value="activate_student">
							<button class="btn btn-sm btn-outline-success" type="submit" data-bs-toggle="tooltip" data-bs-title="Recover deleted data">
								<svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="me-1"><path d="M3.2 7.2a4.8 4.8 0 1 1 1.4 3.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><path d="M2.3 4.6v3.3h3.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Restore
							</button>
						</form>

						<?php // Delete kekal akan buang data terus dari database ?>
						<form method="POST" action="<?= e(app_url('/includes/admin/managment/admin_force_delete_student.php')) ?>" data-confirm-message="Are you sure you want to perform this action?" data-confirm-title="Confirm Permanent Delete">
							<input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
							<input type="hidden" name="action" value="permanent_delete_student">
							<button class="btn btn-sm btn-danger" type="submit" data-bs-toggle="tooltip" data-bs-title="Delete permanently">
								<svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="me-1"><path d="M8 2.1 1.8 13h12.4L8 2.1Z" stroke="currentColor" stroke-width="1.3"/><path d="M8 5.7v3.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><circle cx="8" cy="11" r="0.8" fill="currentColor"/></svg>
								Permanent Delete
							</button>
						</form>
					</td>
				</tr>
			<?php endwhile; ?>
		<?php endif; ?>
		</tbody>
	</table>
</div>

<?php include __DIR__ . '/../../includes/admin/admin_footer.php'; ?>
