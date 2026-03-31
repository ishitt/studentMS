<?php
// Muat fail sambungan database
require_once __DIR__ . '/config/db_connection.php';

// Tajuk halaman utama
$pageTitle = 'Home';

// Query untuk kira jumlah student yang masih aktif dalam sistem
$query = "SELECT COUNT(*) FROM users WHERE role = 'student' AND deleted_at IS NULL";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_row($result);
$totalStudents = (int) $row[0];

// Muatkan header dan navbar
include __DIR__ . '/includes/index_header.php';
include __DIR__ . '/includes/index_navbar.php';
?>

<main id="home" class="container py-5">
	<section class="hero-card p-4 p-md-5 section-block">
		<div class="row align-items-center g-4">
			<div class="col-lg-8">
				<span class="section-eyebrow mb-3">Academic Platform</span>
				<h1 class="display-6 fw-bold mb-3">Secure Student Management System</h1>
				<p class="text-soft mb-4">
					Manage student records with full CRUD, role-based access, soft-delete recovery,
					form validation, prepared statements, and CSRF protection in one professional workflow.
				</p>
				<div class="d-flex gap-2 flex-wrap">
					<a href="<?= e(app_url('/auth/login.php')) ?>" class="btn btn-primary">Login</a>
					<a href="<?= e(app_url('/auth/registration.php')) ?>" class="btn btn-outline-primary">Register Student</a>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="bg-light border rounded-4 p-4 h-100 d-flex flex-column align-items-center justify-content-center text-center gap-1">
					<div class="display-4 fw-bold text-primary"><?= $totalStudents ?></div>
					<div class="small text-uppercase fw-semibold text-muted">Registered Users</div>
					<p class="mb-0 small text-muted">Students registered in the system.</p>
				</div>
			</div>
		</div>
	</section>

	<section id="about" class="content-card p-4 p-md-5 mt-4 section-block">
		<span class="section-eyebrow mb-3">About the Platform</span>
		<div class="row g-4 align-items-center">
			<div class="col-lg-7">
				<h2 class="display-6 fw-bold mb-3">A dependable system for academic administration.</h2>
				<p class="text-soft mb-3">
					Student Management System centralizes admissions, records, and student lifecycle operations in a secure,
					professional interface designed for schools, colleges, and training institutions.
				</p>
				<p class="text-soft mb-0">
					The platform supports structured record handling, role-based access, and efficient day-to-day workflows for administrators and students.
				</p>
			</div>
			<div class="col-lg-5">
				<div class="bg-light border rounded-4 p-4 h-100">
					<h3 class="h5 fw-bold mb-3">Core strengths</h3>
					<ul class="mb-0 text-soft ps-3">
						<li>Organized student records and profile management</li>
						<li>Clear workflows for registration and login</li>
						<li>Secure academic administration with role awareness</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section id="contact" class="content-card p-4 p-md-5 mt-4 section-block">
		<span class="section-eyebrow mb-3">Contact</span>
		<div class="row g-4">
			<div class="col-lg-7">
				<h2 class="display-6 fw-bold mb-3">Get in touch with the academic support team.</h2>
				<p class="text-soft mb-4">
					For onboarding, technical assistance, or partnership enquiries, use the contact details below.
					The public site gives students and staff a clear path into the system.
				</p>
				<div class="row g-3">
					<div class="col-sm-6">
						<div class="bg-light border rounded-4 p-3 h-100">
							<h3 class="h6 fw-bold mb-2">Email</h3>
							<p class="text-soft mb-0">dit4b@gmail.com</p>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="bg-light border rounded-4 p-3 h-100">
							<h3 class="h6 fw-bold mb-2">Phone</h3>
							<p class="text-soft mb-0">01110797400</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="bg-light border rounded-4 p-4 h-100">
					<h3 class="h5 fw-bold mb-3">Office hours</h3>
					<p class="text-soft mb-2">Sunday - Thursday</p>
					<p class="fw-semibold mb-3">8:00 AM to 5:00 PM</p>
					<p class="text-soft mb-0">Politeknik Besut, Trengganu</p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php include __DIR__ . '/includes/index_footer.php'; ?>

