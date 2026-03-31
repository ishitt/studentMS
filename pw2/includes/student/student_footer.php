			</div>
			<div class="student-footer">
				<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
					<p class="student-footer-text mb-0">&copy; <?= date('Y') ?> StudentMS Student Panel. All rights reserved.</p>
					<nav class="student-footer-links" aria-label="Student quick links">
						<a class="student-footer-link" href="<?= e(app_url('/users/student/student_dashboard.php')) ?>">Dashboard</a>
						<a class="student-footer-link" href="<?= e(app_url('/users/student/student_account.php')) ?>">Account Overview</a>
						<a class="student-footer-link" href="<?= e(app_url('/users/student/student_profile.php')) ?>">Profile</a>
						<a class="student-footer-link" href="<?= e(app_url('/users/student/student_help.php')) ?>">Help Center</a>
						<a class="student-footer-link" href="<?= e(app_url('/auth/logout.php')) ?>" data-student-logout-trigger="true">Logout</a>
					</nav>
				</div>
			</div>
		</main>
	</div>
</div>

<div class="modal fade student-logout-modal" id="studentLogoutConfirmModal" tabindex="-1" aria-labelledby="studentLogoutConfirmModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
			<div class="student-logout-head">
				<div class="student-logout-icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 3v8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
						<path d="M8.2 5.1a8 8 0 1 0 7.6 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</div>
				<h5 class="student-logout-title" id="studentLogoutConfirmModalLabel">Confirm Logout</h5>
				<p class="student-logout-subtitle">You are about to sign out from the student panel.</p>
			</div>
			<div class="student-logout-body">
				<p class="student-logout-text">Are you sure you want to continue?</p>
				<div class="student-logout-actions">
					<button type="button" class="btn student-logout-cancel" data-bs-dismiss="modal">Cancel</button>
					<a class="btn btn-danger student-logout-confirm" id="studentLogoutConfirmAction" href="<?= e(app_url('/auth/logout.php')) ?>">Yes, Logout</a>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
	(function () {
		// Tangkap klik logout dan buka modal pengesahan
		const logoutModalElement = document.getElementById('studentLogoutConfirmModal');
		const logoutConfirmAction = document.getElementById('studentLogoutConfirmAction');
		if (logoutModalElement && logoutConfirmAction) {
			const logoutModal = new bootstrap.Modal(logoutModalElement);
			document.querySelectorAll('[data-student-logout-trigger="true"]').forEach(function (logoutLink) {
				logoutLink.addEventListener('click', function (event) {
					event.preventDefault();
					const targetHref = logoutLink.getAttribute('href') || '<?= e(app_url('/auth/logout.php')) ?>';
					logoutConfirmAction.setAttribute('href', targetHref);
					logoutModal.show();
				});
			});
		}
	})();
</script>
</body>
</html>

