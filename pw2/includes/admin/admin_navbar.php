<?php
// Ambil nama fail semasa untuk highlight menu aktif
$current = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="<?= e(app_url('/css/admin/admin_navbar.css')) ?>">

<div class="admin-sidebar-menu">
	<div class="d-grid gap-2">
		<a class="sidebar-link <?= $current === 'admin_dashboard.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">
			<span>Dashboard</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link <?= $current === 'admin_student_list.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">
			<span>Student List</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link <?= $current === 'admin_create_student.php' ? 'active' : '' ?>" href="<?= e(app_url('/includes/admin/managment/admin_create_student.php')) ?>">
			<span>Add Student</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link <?= $current === 'admin_profile.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/admin/admin_profile.php')) ?>">
			<span>Profile</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link" href="#" data-feature-modal-trigger="true" data-feature-modal-target="#adminNotificationModal">
			<span>Notification</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link" href="#" data-feature-modal-trigger="true" data-feature-modal-target="#adminEmailModal">
			<span>Email</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link" href="#" data-feature-modal-trigger="true" data-feature-modal-target="#adminSettingsModal">
			<span>Settings</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
		<a class="sidebar-link" href="<?= e(app_url('/auth/logout.php')) ?>" data-logout-trigger="true">
			<span>Logout</span>
			<span class="dot" aria-hidden="true"></span>
		</a>
	</div>

	<a class="admin-sidebar-profile" href="<?= e(app_url('/users/admin/admin_profile.php')) ?>" aria-label="Open admin profile">
		<span class="admin-sidebar-profile-avatar">
			<?php if (!empty($adminProfileImage)): ?>
				<img src="<?= e(app_url('/' . ltrim((string) $adminProfileImage, '/'))) ?>" alt="<?= e((string) $adminDisplayName) ?> profile image">
			<?php else: ?>
				<?= e(strtoupper(substr((string) $adminDisplayName, 0, 1))) ?>
			<?php endif; ?>
		</span>
		<span>
			<span class="admin-sidebar-profile-name d-block"><?= e((string) $adminDisplayName) ?></span>
			<span class="admin-sidebar-profile-email d-block"><?= e((string) $adminEmail) ?></span>
		</span>
	</a>
</div>

<div class="modal fade feature-info-modal" id="adminSettingsModal" tabindex="-1" aria-labelledby="adminSettingsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body">
				<div class="feature-modal-icon-wrap">
					<div class="feature-modal-icon" aria-hidden="true">
						<svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" stroke="currentColor" stroke-width="1.8"/>
							<path d="M19.2 13.4a7.6 7.6 0 0 0 .06-1.4 7.6 7.6 0 0 0-.06-1.4l1.6-1.24a.9.9 0 0 0 .2-1.16l-1.5-2.6a.9.9 0 0 0-1.08-.4l-1.9.76a7.3 7.3 0 0 0-2.42-1.4l-.28-2.02a.9.9 0 0 0-.9-.76h-3a.9.9 0 0 0-.9.76l-.28 2.02a7.3 7.3 0 0 0-2.42 1.4l-1.9-.76a.9.9 0 0 0-1.08.4l-1.5 2.6a.9.9 0 0 0 .2 1.16l1.6 1.24a7.6 7.6 0 0 0-.06 1.4 7.6 7.6 0 0 0 .06 1.4l-1.6 1.24a.9.9 0 0 0-.2 1.16l1.5 2.6a.9.9 0 0 0 1.08.4l1.9-.76c.72.6 1.54 1.06 2.42 1.4l.28 2.02c.06.44.44.76.9.76h3c.46 0 .84-.32.9-.76l.28-2.02a7.3 7.3 0 0 0 2.42-1.4l1.9.76a.9.9 0 0 0 1.08-.4l1.5-2.6a.9.9 0 0 0-.2-1.16l-1.6-1.24Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<h3 class="feature-modal-title" id="adminSettingsModalLabel">Settings Coming Soon</h3>
				<p class="feature-modal-desc">We are preparing a full admin settings center for system preferences and account controls.</p>
				<div class="feature-modal-panel">
					<div class="feature-modal-panel-title">Planned Features:</div>
					<ul class="feature-modal-list">
						<li>Theme and display preferences</li>
						<li>Security and access controls</li>
						<li>System backup options</li>
						<li>Personal account customizations</li>
					</ul>
				</div>
				<div class="feature-modal-actions">
					<button type="button" class="btn feature-modal-btn-close" data-bs-dismiss="modal">Close</button>
					<a class="feature-modal-btn-dashboard" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">&larr; Back to Dashboard</a>
					<a class="feature-modal-btn-recovery" href="<?= e(app_url('/admin/recovery-data')) ?>" title="Recover deleted data" data-bs-toggle="tooltip" data-bs-title="Recover deleted data">
						<svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="me-1">
							<path d="M3.2 7.2a4.8 4.8 0 1 1 1.4 3.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
							<path d="M2.3 4.6v3.3h3.3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
						Recovery Data
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade feature-info-modal" id="adminNotificationModal" tabindex="-1" aria-labelledby="adminNotificationModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body">
				<div class="feature-modal-icon-wrap">
					<div class="feature-modal-icon" aria-hidden="true">
						<svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 3a5 5 0 0 0-5 5v2.3a4 4 0 0 1-1.17 2.83l-1.3 1.3a1.2 1.2 0 0 0 .85 2.05h13.24a1.2 1.2 0 0 0 .85-2.05l-1.3-1.3A4 4 0 0 1 17 10.3V8a5 5 0 0 0-5-5Z" stroke="currentColor" stroke-width="1.8"/>
							<path d="M9.5 18.5a2.5 2.5 0 0 0 5 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
						</svg>
					</div>
				</div>
				<h3 class="feature-modal-title" id="adminNotificationModalLabel">Notifications Coming Soon</h3>
				<p class="feature-modal-desc">A centralized notification hub is coming to keep you updated on important library actions.</p>
				<div class="feature-modal-panel">
					<div class="feature-modal-panel-title">Planned Features:</div>
					<ul class="feature-modal-list">
						<li>Real-time student account alerts</li>
						<li>Overdue and return reminders</li>
						<li>System activity summaries</li>
						<li>Priority warnings and updates</li>
					</ul>
				</div>
				<div class="feature-modal-actions">
					<button type="button" class="btn feature-modal-btn-close" data-bs-dismiss="modal">Close</button>
					<a class="feature-modal-btn-dashboard" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">&larr; Back to Dashboard</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade feature-info-modal" id="adminEmailModal" tabindex="-1" aria-labelledby="adminEmailModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-body">
				<div class="feature-modal-icon-wrap">
					<div class="feature-modal-icon" aria-hidden="true">
						<svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="3" y="5" width="18" height="14" rx="2.2" stroke="currentColor" stroke-width="1.8"/>
							<path d="m4.5 7.2 6.2 5a2 2 0 0 0 2.6 0l6.2-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
				</div>
				<h3 class="feature-modal-title" id="adminEmailModalLabel">Email Center Coming Soon</h3>
				<p class="feature-modal-desc">We are building an email center to simplify communication with students from one place.</p>
				<div class="feature-modal-panel">
					<div class="feature-modal-panel-title">Planned Features:</div>
					<ul class="feature-modal-list">
						<li>Broadcast email campaigns</li>
						<li>Template-based announcements</li>
						<li>Automated reminder emails</li>
						<li>Delivery and open status tracking</li>
					</ul>
				</div>
				<div class="feature-modal-actions">
					<button type="button" class="btn feature-modal-btn-close" data-bs-dismiss="modal">Close</button>
					<a class="feature-modal-btn-dashboard" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">&larr; Back to Dashboard</a>
				</div>
			</div>
		</div>
	</div>
</div>

