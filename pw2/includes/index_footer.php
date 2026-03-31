<footer class="site-footer-shell mt-5">
	<!-- Footer untuk halaman awam -->
	<div class="container">
		<div class="site-footer px-4 px-md-5 py-4 py-md-5">
			<div class="row g-4">
				<div class="col-lg-3 col-md-6">
					<a class="footer-brand" href="<?= e(app_url('/index.php') . '#home') ?>">Student<span>MS</span></a>
					<p class="footer-copy mt-3 mb-0">
						Manage student records, registration, and academic workflows with a clear and reliable platform.
					</p>
				</div>
				<div class="col-lg-3 col-md-6 footer-links-col">
					<h2 class="footer-title">Quick Links</h2>
					<ul class="footer-links list-unstyled mb-0">
						<li><a href="<?= e(app_url('/index.php') . '#home') ?>">Home</a></li>
						<li><a href="<?= e(app_url('/index.php') . '#about') ?>">About</a></li>
						<li><a href="<?= e(app_url('/register.php')) ?>">Register</a></li>
						<li><a href="<?= e(app_url('/login.php')) ?>">Login</a></li>
						<li><a href="<?= e(app_url('/index.php') . '#contact') ?>">Contact</a></li>
					</ul>
				</div>
				<div class="col-lg-3 col-md-6">
					<h2 class="footer-title">Platform Highlights</h2>
					<ul class="footer-services list-unstyled mb-0 footer-muted">
						<li><strong>Records:</strong> Maintain student information in one organized dashboard.</li>
						<li><strong>Access:</strong> Support role-based flows for admin and student users.</li>
						<li><strong>Security:</strong> Protect forms and sessions with safer handling.</li>
					</ul>
				</div>
				<div class="col-lg-3 col-md-6">
					<h2 class="footer-title">Contact Us</h2>
					<ul class="footer-contact list-unstyled mb-0">
						<li><a href="tel:01110797400">01110797400</a></li>
						<li><a href="mailto:dit4b@gmail.com">dit4b@gmail.com</a></li>
						<li>Sunday - Thursday</li>
						<li>8:00 AM - 5:00 PM</li>
						<li>Politeknik Besut, Trengganu</li>
					</ul>
				</div>
			</div>

			<div class="footer-divider my-4"></div>

			<div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
				<div class="footer-social">
					<a class="footer-social-link" href="#" aria-label="Facebook">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-7h2.3l.4-3h-2.7V9.1c0-.9.3-1.6 1.6-1.6H16V4.8c-.3 0-.9-.1-1.8-.1-3 0-4.8 1.8-4.8 5V11H7v3h2.4v7h4.1Z"/></svg>
					</a>
					<a class="footer-social-link" href="#" aria-label="Twitter">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 7.2c.8-.1 1.5-.5 2.1-1.1-.7.4-1.6.7-2.4.8a3.8 3.8 0 0 0-6.6 2.6c0 .3 0 .6.1.9A10.8 10.8 0 0 1 4.3 6.7a3.8 3.8 0 0 0 1.2 5.1c-.6 0-1.2-.2-1.7-.5 0 1.8 1.2 3.3 2.9 3.7-.3.1-.7.1-1 .1-.2 0-.5 0-.7-.1.5 1.5 1.9 2.6 3.6 2.7A7.7 7.7 0 0 1 3 19.4a10.8 10.8 0 0 0 5.8 1.7c7 0 10.9-5.8 10.9-10.9v-.5c.8-.5 1.4-1.1 1.9-1.8-.7.3-1.5.5-2.3.6.8-.5 1.4-1.2 1.7-2.1-.7.4-1.5.8-2.4 1Z"/></svg>
					</a>
					<a class="footer-social-link" href="#" aria-label="Instagram">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9a4.5 4.5 0 0 1-4.5 4.5h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3Zm0 1.8a2.7 2.7 0 0 0-2.7 2.7v9a2.7 2.7 0 0 0 2.7 2.7h9a2.7 2.7 0 0 0 2.7-2.7v-9a2.7 2.7 0 0 0-2.7-2.7h-9Zm9.7 1.3a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2ZM12 7.4A4.6 4.6 0 1 1 7.4 12 4.6 4.6 0 0 1 12 7.4Zm0 1.8A2.8 2.8 0 1 0 14.8 12 2.8 2.8 0 0 0 12 9.2Z"/></svg>
					</a>
				</div>

				<p class="footer-copy mb-0">&copy; 2026 Student Management System. All Rights Reserved</p>
			</div>
		</div>
	</div>
</footer>

<!-- Panggil Bootstrap JS untuk komponen interaktif -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

