<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../../config/db_connection.php';
require_role('admin');

// Hanya benarkan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	redirect_to('/users/admin/admin_student_list.php');
}

// Ambil id student dari form
$studentIdInput = isset($_POST['id']) ? $_POST['id'] : '';
if (!ctype_digit((string) $studentIdInput) || (int) $studentIdInput <= 0) {
	$_SESSION['flash_error'] = 'Invalid student id.';
	redirect_to('/users/admin/admin_student_list.php');
}

$studentId = (int) $studentIdInput;

// Soft delete student dengan isi deleted_at
$stmt = $conn->prepare("UPDATE users SET deleted_at = NOW() WHERE id = ? AND role='student' AND deleted_at IS NULL");
$stmt->bind_param('i', $studentId);
$stmt->execute();

// Simpan flash message untuk paparan di page seterusnya
if ($stmt->affected_rows > 0) {
	$_SESSION['flash_success'] = 'Student moved to recovery successfully.';
} else {
	$_SESSION['flash_error'] = 'Unable to delete. Student may already be in recovery or not found.';
}

// Kembali ke senarai student
redirect_to('/users/admin/admin_student_list.php');

