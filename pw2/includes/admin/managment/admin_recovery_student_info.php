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

// Restore student dengan kosongkan deleted_at
$stmt = $conn->prepare("UPDATE users SET deleted_at = NULL WHERE id = ? AND role='student' AND deleted_at IS NOT NULL");
$stmt->bind_param('i', $studentId);
$stmt->execute();

// Simpan flash message
if ($stmt->affected_rows > 0) {
	$_SESSION['flash_success'] = 'Student activated successfully.';
} else {
	$_SESSION['flash_error'] = 'Unable to activate. Student may already be active or not found.';
}

// Kembali ke senarai student
redirect_to('/users/admin/admin_student_list.php');

