<?php
// Ambil nama fail semasa untuk paparkan menu aktif
$currentPage = basename($_SERVER['PHP_SELF']);
?>


<nav class="navbar navbar-expand-lg navbar-light sticky-top site-navbar">
	<div class="container">
		<a class="navbar-brand header-brand" href="<?= e(app_url('/index.php') . '#home') ?>">Student<span>MS</span></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="mainNav">
			<ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
				<li class="nav-item">
					<a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= e(app_url('/index.php') . '#home') ?>">Home</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?= $currentPage === 'register.php' ? 'active' : '' ?>" href="<?= e(app_url('/register.php')) ?>">Register</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?= $currentPage === 'login.php' ? 'active' : '' ?>" href="<?= e(app_url('/login.php')) ?>">Login</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?= e(app_url('/index.php') . '#about') ?>">About</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?= e(app_url('/index.php') . '#contact') ?>">Contact</a>
				</li>
			</ul>
		</div>
	</div>
</nav>

