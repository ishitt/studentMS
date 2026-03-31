<?php
// Jika page tidak set title, guna tajuk default student
if (!isset($studentPageTitle) || trim((string) $studentPageTitle) === '') {
	$studentPageTitle = 'Student Panel';
}

// Jika page tidak set subtitle, guna subtitle default
if (!isset($studentPageSubtitle) || trim((string) $studentPageSubtitle) === '') {
	$studentPageSubtitle = 'Manage your student account and keep your information up to date.';
}

// Data default untuk paparan header student
$studentDisplayName = (string) ($_SESSION['name'] ?? 'Student');
$studentDisplayEmail = (string) ($_SESSION['email'] ?? 'student@local');
$studentProfileImage = '';

if (isset($conn) && current_user_id() > 0) {
	try {
		$stmt = $conn->prepare("SELECT name, email, profile_image FROM users WHERE id = ? AND role = 'student' LIMIT 1");
		$userId = current_user_id();
		$stmt->bind_param('i', $userId);
		$stmt->execute();
		$row = $stmt->get_result()->fetch_assoc();
		if (!empty($row['name'])) {
			$studentDisplayName = (string) $row['name'];
		}
		if (!empty($row['email'])) {
			$studentDisplayEmail = (string) $row['email'];
		}
		if (!empty($row['profile_image'])) {
			$studentProfileImage = (string) $row['profile_image'];
		}
	} catch (mysqli_sql_exception $ex) {
		// Guna data default jika query profile image gagal
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e((string) $studentPageTitle) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= e(app_url('/css/student/student_header.css')) ?>">
</head>
<body>
<div class="container-fluid py-3 py-lg-4 student-shell">
	<div class="row g-3 g-lg-4 student-layout">
		<aside class="col-12 col-lg-3 col-xl-2">
			<!-- Mobile navigation bar: brand and sidebar toggle (hidden on desktop). -->
			<div class="d-flex d-lg-none justify-content-between align-items-center student-mobile-bar mb-2">
				<a class="student-brand" href="<?= e(app_url('/users/student/student_dashboard.php')) ?>">Student<span>MS</span></a>
				<button class="student-sidebar-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#studentSidebarNav" aria-expanded="false" aria-controls="studentSidebarNav">
					<svg width="16" height="12" viewBox="0 0 16 12" fill="currentColor" aria-hidden="true"><rect width="16" height="2" rx="1"/><rect y="5" width="16" height="2" rx="1"/><rect y="10" width="16" height="2" rx="1"/></svg>
					Menu
				</button>
			</div>
			<!-- Sidebar: always visible on desktop, collapsible on mobile. -->
			<div class="collapse d-lg-block student-sidebar-collapse" id="studentSidebarNav">
				<div class="student-sidebar p-3 p-md-4 h-100">
					<a class="student-brand d-none d-lg-inline-block mb-4" href="<?= e(app_url('/users/student/student_dashboard.php')) ?>">Student<span>MS</span></a>
					<div class="menu-title mb-2">Menu</div>
					<?php include __DIR__ . '/student_navbar.php'; ?>
				</div>
			</div>
		</aside>
		<main class="col-12 col-lg-9 col-xl-10 student-main-column">
			<div class="student-topbar p-3 p-md-4 mb-3">
				<div class="d-flex justify-content-between align-items-start align-items-md-center gap-3 flex-wrap">
					<div>
						<h1 class="page-title mb-1"><?= e((string) $studentPageTitle) ?></h1>
						<p class="page-subtitle mb-0"><?= e((string) $studentPageSubtitle) ?></p>
					</div>
					<div class="student-topbar-actions">
						<a class="student-icon-btn" href="<?= e(app_url('/users/student/student_help.php')) ?>" aria-label="Help Center" title="Help Center">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
								<path d="M8 14.2A6.2 6.2 0 1 0 8 1.8a6.2 6.2 0 0 0 0 12.4Z" stroke="currentColor" stroke-width="1.2"/>
								<path d="M6.7 6.2a1.43 1.43 0 1 1 2.23 1.2c-.7.48-.93.77-.93 1.43" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
								<path d="M8 11.3h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
							</svg>
						</a>
						<a class="student-user-card" href="<?= e(app_url('/users/student/student_profile.php')) ?>" aria-label="Open my profile">
							<span class="student-user-avatar">
								<?php if ($studentProfileImage !== ''): ?>
									<img src="<?= e(app_url('/' . ltrim($studentProfileImage, '/'))) ?>" alt="<?= e($studentDisplayName) ?> profile image">
								<?php else: ?>
									<?= e(strtoupper(substr($studentDisplayName, 0, 1))) ?>
								<?php endif; ?>
							</span>
							<span class="student-user-text">
								<span class="student-user-name"><?= e($studentDisplayName) ?></span>
								<span class="student-user-email"><?= e($studentDisplayEmail) ?></span>
							</span>
						</a>
						<a class="student-icon-btn" href="<?= e(app_url('/auth/logout.php')) ?>" data-student-logout-trigger="true" aria-label="Logout" title="Logout">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
								<path d="M6 2.3H3.9A1.4 1.4 0 0 0 2.5 3.7v8.6a1.4 1.4 0 0 0 1.4 1.4H6" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
								<path d="M9.2 11.2 12.5 8 9.2 4.8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M12.3 8H5.6" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
							</svg>
						</a>
					</div>
				</div>
			</div>
			<div class="student-content p-3 p-md-4">

