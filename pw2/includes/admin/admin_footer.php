			</div>
			<div class="admin-footer">
				<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
					<p class="admin-footer-text mb-0">&copy; <?= date('Y') ?> StudentMS Admin Panel. All rights reserved.</p>
					<nav class="admin-footer-links" aria-label="Admin quick links">
						<a class="admin-footer-link" href="<?= e(app_url('/users/admin/admin_dashboard.php')) ?>">Dashboard</a>
						<a class="admin-footer-link" href="<?= e(app_url('/users/admin/admin_student_list.php')) ?>">Student List</a>
						<a class="admin-footer-link" href="<?= e(app_url('/includes/admin/managment/admin_create_student.php')) ?>">Add Student</a>
						<a class="admin-footer-link" href="<?= e(app_url('/users/admin/admin_profile.php')) ?>">Profile</a>
						<a class="admin-footer-link" href="<?= e(app_url('/auth/logout.php')) ?>" data-logout-trigger="true">Logout</a>
					</nav>
				</div>
			</div>
		</main>
	</div>
</div>

<div class="modal fade admin-logout-modal" id="adminLogoutConfirmModal" tabindex="-1" aria-labelledby="adminLogoutConfirmModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
			<div class="admin-logout-head">
				<div class="admin-logout-icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 3v8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
						<path d="M8.2 5.1a8 8 0 1 0 7.6 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</div>
				<h5 class="admin-logout-title" id="adminLogoutConfirmModalLabel">Confirm Logout</h5>
				<p class="admin-logout-subtitle">You are about to sign out from the admin panel.</p>
			</div>
			<div class="admin-logout-body">
				<p class="admin-logout-text">Are you sure you want to continue?</p>
				<div class="admin-logout-actions">
					<button type="button" class="btn admin-logout-cancel" data-bs-dismiss="modal">Cancel</button>
					<a class="btn btn-danger admin-logout-confirm" id="adminLogoutConfirmAction" href="<?= e(app_url('/auth/logout.php')) ?>">Yes, Logout</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="adminActionConfirmModal" tabindex="-1" aria-labelledby="adminActionConfirmModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content border-0 shadow">
			<div class="modal-header bg-warning-subtle">
				<h5 class="modal-title d-flex align-items-center gap-2" id="adminActionConfirmModalLabel">
					<svg width="18" height="18" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M8 2.1 1.8 13h12.4L8 2.1Z" stroke="currentColor" stroke-width="1.3"/>
						<path d="M8 5.7v3.4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
						<circle cx="8" cy="11" r="0.8" fill="currentColor"/>
					</svg>
					<span id="adminActionConfirmTitle">Confirm Action</span>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p class="mb-0" id="adminActionConfirmMessage">Are you sure you want to perform this action?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="adminActionConfirmProceed">Yes, Continue</button>
			</div>
		</div>
	</div>
</div>

<button class="back-to-top" type="button" id="backToTop" aria-label="Back to top">&#8593;</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
	(function () {
		// Sembunyikan alert biasa selepas beberapa saat
		const alerts = document.querySelectorAll('.alert:not([data-persist="true"])');
		alerts.forEach(function (alertEl) {
			setTimeout(function () {
				alertEl.classList.add('fade');
				setTimeout(function () {
					alertEl.remove();
				}, 250);
			}, 4500);
		});

		// Disable butang submit selepas form valid dihantar
		document.querySelectorAll('form').forEach(function (form) {
			form.addEventListener('submit', function (event) {
				if (form.hasAttribute('data-confirm-message') && form.dataset.confirmed !== '1') {
					return;
				}

				if (event.defaultPrevented) {
					return;
				}

				if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
					return;
				}

				const submitBtn = form.querySelector('button[type="submit"]');
				if (!submitBtn) {
					return;
				}

				submitBtn.disabled = true;
				if (!submitBtn.dataset.originalText) {
					submitBtn.dataset.originalText = submitBtn.innerHTML;
				}
				submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';
			});
		});

		// Aktifkan semua tooltip Bootstrap
		const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
		tooltipTriggerList.forEach(function (tooltipTriggerEl) {
			new bootstrap.Tooltip(tooltipTriggerEl);
		});

		// Papar butang back-to-top bila user scroll ke bawah
		const backToTopBtn = document.getElementById('backToTop');
		if (backToTopBtn) {
			window.addEventListener('scroll', function () {
				if (window.scrollY > 260) {
					backToTopBtn.classList.add('visible');
				} else {
					backToTopBtn.classList.remove('visible');
				}
			});

			backToTopBtn.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}

		// Sediakan modal pengesahan logout dan action
		const logoutModalElement = document.getElementById('adminLogoutConfirmModal');
		const logoutConfirmAction = document.getElementById('adminLogoutConfirmAction');
		const actionConfirmModalElement = document.getElementById('adminActionConfirmModal');
		const actionConfirmTitle = document.getElementById('adminActionConfirmTitle');
		const actionConfirmMessage = document.getElementById('adminActionConfirmMessage');
		const actionConfirmProceed = document.getElementById('adminActionConfirmProceed');
		let pendingActionForm = null;
		// Tangkap klik logout dan buka modal pengesahan
		if (logoutModalElement && logoutConfirmAction) {
			const logoutModal = new bootstrap.Modal(logoutModalElement);
			document.querySelectorAll('[data-logout-trigger="true"]').forEach(function (logoutLink) {
				logoutLink.addEventListener('click', function (event) {
					event.preventDefault();
					const targetHref = logoutLink.getAttribute('href') || '<?= e(app_url('/auth/logout.php')) ?>';
					logoutConfirmAction.setAttribute('href', targetHref);
					logoutModal.show();
				});
			});
		}

		// Guna satu modal yang sama untuk pengesahan action form
		if (actionConfirmModalElement && actionConfirmProceed) {
			const actionConfirmModal = new bootstrap.Modal(actionConfirmModalElement);

			document.querySelectorAll('form[data-confirm-message]').forEach(function (actionForm) {
				actionForm.addEventListener('submit', function (event) {
					if (actionForm.dataset.confirmed === '1') {
						actionForm.dataset.confirmed = '0';
						return;
					}

					event.preventDefault();
					const title = actionForm.getAttribute('data-confirm-title') || 'Confirm Action';
					const message = actionForm.getAttribute('data-confirm-message') || 'Are you sure you want to perform this action?';
					if (actionConfirmTitle) {
						actionConfirmTitle.textContent = title;
					}
					if (actionConfirmMessage) {
						actionConfirmMessage.textContent = message;
					}
					pendingActionForm = actionForm;
					actionConfirmModal.show();
				});
			});

			actionConfirmProceed.addEventListener('click', function () {
				if (!pendingActionForm) {
					return;
				}

				pendingActionForm.dataset.confirmed = '1';
				actionConfirmModal.hide();
				pendingActionForm.requestSubmit();
				pendingActionForm = null;
			});
		}

		// Buka feature modal berdasarkan target yang dipilih
		document.querySelectorAll('[data-feature-modal-trigger="true"]').forEach(function (trigger) {
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				const targetSelector = trigger.getAttribute('data-feature-modal-target');
				if (!targetSelector) {
					return;
				}

				const modalEl = document.querySelector(targetSelector);
				if (!modalEl) {
					return;
				}

				bootstrap.Modal.getOrCreateInstance(modalEl).show();
			});
		});
	})();
</script>
</body>
</html>

