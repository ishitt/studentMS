<?php
// Muat fail sambungan database dan helper
require_once __DIR__ . '/../config/db_connection.php';

// Kosongkan semua data dalam session
$_SESSION = [];

// Buang cookie session dari browser
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();

	setcookie(
		session_name(),
		'',
		time() - 42000,
		$params['path'],
		$params['domain'],
		(bool) $params['secure'],
		(bool) $params['httponly']
	);
}

// Tamatkan session dan kembali ke login
session_destroy();
redirect_to('/auth/login.php');

