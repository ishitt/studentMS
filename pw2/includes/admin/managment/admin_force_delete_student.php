<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../../config/db_connection.php';
require_role('admin');

// Hanya benarkan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	redirect_to('/admin/recovery-data/index.php');
}

// Ambil id student dari form
$studentIdInput = isset($_POST['id']) ? $_POST['id'] : '';
if (!ctype_digit((string) $studentIdInput) || (int) $studentIdInput <= 0) {
	$_SESSION['flash_error'] = 'Invalid student id.';
	redirect_to('/admin/recovery-data/index.php');
}

$studentId = (int) $studentIdInput;

// Delete data student secara kekal
$stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student' AND deleted_at IS NOT NULL");
$stmt->bind_param('i', $studentId);
$stmt->execute();

// Simpan flash message
if ($stmt->affected_rows > 0) {
	$_SESSION['flash_success'] = 'Student permanently deleted.';
} else {
	$_SESSION['flash_error'] = 'Unable to permanently delete. Student may already be active or not found.';
}

// Kembali ke halaman recovery
redirect_to('/admin/recovery-data/index.php');
