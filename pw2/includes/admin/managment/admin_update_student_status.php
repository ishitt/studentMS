<?php
// Muat fail sambungan database dan semak role admin
require_once __DIR__ . '/../../../config/db_connection.php';
require_role('admin');

// Hanya benarkan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash_error'] = 'Invalid request method.';
    redirect_to('/users/admin/admin_student_list.php');
}

// Ambil data dari form
$id = (int) ($_POST['id'] ?? 0);
$action = trim((string) ($_POST['action'] ?? ''));

// Semak id student
if ($id <= 0) {
    $_SESSION['flash_error'] = 'Invalid student ID.';
    redirect_to('/users/admin/admin_student_list.php');
}

// Semak action yang dibenarkan
if (!in_array($action, ['set_active', 'set_inactive'], true)) {
    $_SESSION['flash_error'] = 'Invalid status action.';
    redirect_to('/users/admin/admin_student_list.php');
}

// Tukar action kepada nilai status
$targetStatus = $action === 'set_active' ? 1 : 0;

// Update status student
$stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ? AND role = 'student' AND deleted_at IS NULL");
$stmt->bind_param('ii', $targetStatus, $id);
$stmt->execute();

// Simpan flash message
if ($stmt->affected_rows > 0) {
    if ($targetStatus === 1) {
        $_SESSION['flash_success'] = 'Student activated successfully.';
    } else {
        $_SESSION['flash_success'] = 'Student deactivated successfully.';
    }
} else {
    $_SESSION['flash_error'] = 'No changes made. Student may not exist or already in selected status.';
}

// Kembali ke halaman student list
redirect_to('/users/admin/admin_student_list.php');
