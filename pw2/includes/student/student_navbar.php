<?php
// Ambil nama fail semasa untuk highlight menu aktif
$current = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="<?= e(app_url('/css/student/student_navbar.css')) ?>">

<div class="student-nav-wrap">
	<div class="d-grid gap-2">
		<a class="sidebar-link <?= $current === 'student_dashboard.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/student/student_dashboard.php')) ?>"><span>Dashboard</span><span class="dot" aria-hidden="true"></span></a>
		<a class="sidebar-link <?= $current === 'student_account.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/student/student_account.php')) ?>"><span>Account Overview</span><span class="dot" aria-hidden="true"></span></a>
		<a class="sidebar-link <?= $current === 'student_profile.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/student/student_profile.php')) ?>"><span>My Profile</span><span class="dot" aria-hidden="true"></span></a>
		<a class="sidebar-link <?= $current === 'student_help.php' ? 'active' : '' ?>" href="<?= e(app_url('/users/student/student_help.php')) ?>"><span>Help Center</span><span class="dot" aria-hidden="true"></span></a>
		<a class="sidebar-link" href="<?= e(app_url('/auth/logout.php')) ?>" data-student-logout-trigger="true"><span>Logout</span><span class="dot" aria-hidden="true"></span></a>
	</div>

	<a class="student-nav-profile" href="<?= e(app_url('/users/student/student_profile.php')) ?>" aria-label="Open my profile">
		<span class="student-nav-avatar">
			<?php if (!empty($studentProfileImage)): ?>
				<img src="<?= e(app_url('/' . ltrim((string) $studentProfileImage, '/'))) ?>" alt="<?= e((string) $studentDisplayName) ?> profile image">
			<?php else: ?>
				<?= e(strtoupper(substr((string) $studentDisplayName, 0, 1))) ?>
			<?php endif; ?>
		</span>
		<span>
			<span class="student-nav-name d-block"><?= e((string) $studentDisplayName) ?></span>
			<span class="student-nav-email d-block"><?= e((string) $studentDisplayEmail) ?></span>
		</span>
	</a>
</div>

