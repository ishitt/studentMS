<?php
// Jika page tidak set title, guna tajuk default admin
if (!isset($adminPageTitle) || trim((string) $adminPageTitle) === '') {
	$adminPageTitle = 'Admin Panel';
}

// Data default yang dipaparkan jika query user gagal
$adminDisplayName = 'Admin';
$adminEmail = 'admin@pw2.local';
$adminProfileImage = '';
if (isset($conn) && current_user_id() > 0) {
	$role = 'admin';
	$userId = current_user_id();
	try {
		// Cuba ambil sekali dengan profile image
		$stmt = $conn->prepare('SELECT name, email, profile_image FROM users WHERE id = ? AND role = ? LIMIT 1');
		$stmt->bind_param('is', $userId, $role);
		$stmt->execute();
		$adminRow = $stmt->get_result()->fetch_assoc();
	} catch (mysqli_sql_exception $ex) {
		// Fallback untuk database lama yang tiada profile_image
		$stmt = $conn->prepare('SELECT name, email FROM users WHERE id = ? AND role = ? LIMIT 1');
		$stmt->bind_param('is', $userId, $role);
		$stmt->execute();
		$adminRow = $stmt->get_result()->fetch_assoc();
	}
	if (!empty($adminRow['name'])) {
		$adminDisplayName = (string) $adminRow['name'];
	}
	if (!empty($adminRow['email'])) {
		$adminEmail = (string) $adminRow['email'];
	}
	if (!empty($adminRow['profile_image'])) {
		$adminProfileImage = (string) $adminRow['profile_image'];
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e((string) $adminPageTitle) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= e(app_url('/css/admin/admin_header.css')) ?>">
</head>
<body>
<div class="container-fluid py-3 py-lg-4 admin-shell">
	<div class="row g-3 g-lg-4 admin-layout">
		<aside class="col-12 col-lg-3 col-xl-2">
			<!-- Mobile navigation bar: brand and sidebar toggle (hidden on desktop). -->
			<div class="d-flex d-lg-none justify-content-between align-items-center admin-mobile-bar mb-2">
				<a class="admin-brand" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">Student<span>MS</span></a>
				<button class="admin-sidebar-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebarNav" aria-expanded="false" aria-controls="adminSidebarNav">
					<svg width="16" height="12" viewBox="0 0 16 12" fill="currentColor" aria-hidden="true"><rect width="16" height="2" rx="1"/><rect y="5" width="16" height="2" rx="1"/><rect y="10" width="16" height="2" rx="1"/></svg>
					Menu
				</button>
			</div>
			<!-- Sidebar: always visible on desktop, collapsible on mobile. -->
			<div class="collapse d-lg-block admin-sidebar-collapse" id="adminSidebarNav">
				<div class="admin-sidebar p-3 p-md-4 h-100">
					<a class="admin-brand d-none d-lg-inline-block mb-4" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">Student<span>MS</span></a>
					<div class="menu-title mb-2">Menu</div>
					<?php include __DIR__ . '/admin_navbar.php'; ?>
				</div>
			</div>
		</aside>
		<main class="col-12 col-lg-9 col-xl-10 admin-main-column">
			<div class="admin-topbar p-3 p-md-4 mb-3">
				<div class="d-flex justify-content-between align-items-start align-items-md-center gap-3 flex-wrap">
					<div>
						<h1 class="page-title mb-1"><?= e((string) $adminPageTitle) ?></h1>
						<p class="page-subtitle mb-0">Manage student records and monitor platform activity.</p>
					</div>
					<div class="admin-topbar-actions">
						<a class="admin-icon-btn" href="#adminNotificationModal" data-bs-toggle="modal" data-bs-target="#adminNotificationModal" aria-label="Notifications" title="Notifications">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
								<path d="M8 1.2a3.5 3.5 0 0 0-3.5 3.5v1.12c0 .85-.34 1.67-.94 2.27L2.7 8.96a.9.9 0 0 0 .64 1.54h9.32a.9.9 0 0 0 .64-1.54l-.86-.87a3.2 3.2 0 0 1-.94-2.27V4.7A3.5 3.5 0 0 0 8 1.2Z" stroke="currentColor" stroke-width="1.2"/>
								<path d="M6.2 11.8a1.8 1.8 0 0 0 3.6 0" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
							</svg>
						</a>
						<a class="admin-icon-btn" href="#adminEmailModal" data-bs-toggle="modal" data-bs-target="#adminEmailModal" aria-label="Email" title="Email">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
								<rect x="1.5" y="2.75" width="13" height="10.5" rx="1.8" stroke="currentColor" stroke-width="1.2"/>
								<path d="m2.4 4.15 4.72 3.55a1.5 1.5 0 0 0 1.76 0l4.72-3.55" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
						<a class="admin-user-card" href="<?= e(app_url('/users/admin/admin_profile.php')) ?>" aria-label="Open admin profile">
							<span class="admin-avatar">
								<?php if ($adminProfileImage !== ''): ?>
									<img src="<?= e(app_url('/' . ltrim($adminProfileImage, '/'))) ?>" alt="<?= e($adminDisplayName) ?> avatar">
								<?php else: ?>
									<?= e(strtoupper(substr($adminDisplayName, 0, 1))) ?>
								<?php endif; ?>
							</span>
							<span class="admin-user-text">
								<span class="admin-user-name"><?= e($adminDisplayName) ?></span>
								<span class="admin-user-email"><?= e($adminEmail) ?></span>
							</span>
						</a>
					</div>
				</div>
			</div>
			<div class="admin-content p-3 p-md-4">

