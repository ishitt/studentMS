<?php
// Muat fail sambungan database dan semak role student
require_once __DIR__ . '/../../config/db_connection.php';
require_role('student');

// Tajuk halaman student
$studentPageTitle = 'Help Center';
$studentPageSubtitle = 'Find support guidance, common fixes, and contact details for your student account.';
include __DIR__ . '/../../includes/student/student_header.php';
?>

<div class="row g-3 mb-3">
	<div class="col-lg-8">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted text-uppercase fw-semibold mb-2">Help Center</div>
			<h3 class="h5 mb-2">Need help with your student account?</h3>
			<p class="mb-0 text-muted">This page gives students a clear place to find support, understand what they can do in the system, and know who to contact.</p>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<div class="small text-muted text-uppercase fw-semibold mb-2">Support Hours</div>
			<div class="fw-semibold">Sunday - Thursday</div>
			<div class="text-muted">8:00 AM - 5:00 PM</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-md-6 col-xl-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<h3 class="h6 mb-2">What you can do</h3>
			<ul class="mb-0 ps-3 text-muted">
				<li>View your student account details.</li>
				<li>Update your personal and academic information.</li>
				<li>Upload and change your profile image.</li>
			</ul>
		</div>
	</div>
	<div class="col-md-6 col-xl-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<h3 class="h6 mb-2">Common issues</h3>
			<ul class="mb-0 ps-3 text-muted">
				<li>Use images smaller than 2MB.</li>
				<li>Make sure email format is correct.</li>
				<li>Check matric number carefully before saving.</li>
			</ul>
		</div>
	</div>
	<div class="col-md-12 col-xl-4">
		<div class="card-soft p-3 p-md-4 h-100">
			<h3 class="h6 mb-2">Contact support</h3>
			<p class="mb-2"><strong>Email:</strong> dit4b@gmail.com</p>
			<p class="mb-2"><strong>Phone:</strong> 01110797400</p>
			<p class="mb-0"><strong>Office:</strong> Politeknik Besut, Trengganu</p>
		</div>
	</div>
</div>

<div class="card-soft p-3 p-md-4 mt-3">
	<h3 class="h6 mb-2">Recommended steps before contacting admin</h3>
	<ol class="mb-0 ps-3 text-muted">
		<li>Refresh the page and try again.</li>
		<li>Use a smaller image if profile upload fails.</li>
		<li>Verify all fields are filled correctly before saving.</li>
	</ol>
</div>

<?php include __DIR__ . '/../../includes/student/student_footer.php'; ?>