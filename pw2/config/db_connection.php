<?php
// Aktifkan error MySQLi supaya senang kesan masalah query
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Tetapan asas aplikasi
if (!defined('APP_NAME')) {
	define('APP_NAME', 'PW2 Student Management');
}

if (!defined('APP_BASE_URL')) {
	define('APP_BASE_URL', '/pw2');
}

// Mulakan session jika belum dimulakan
if (session_status() === PHP_SESSION_NONE) {
	session_set_cookie_params([
		'lifetime' => 0,
		'path' => '/',
		'domain' => '',
		'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
		'httponly' => true,
		'samesite' => 'Lax',
	]);
	session_start();
}

// Maklumat sambungan database
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'pw2_db';

// Buka sambungan ke database
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
$conn->set_charset('utf8mb4');

// Function untuk bina URL penuh aplikasi
function app_url($path = '')
{
	$base = rtrim(APP_BASE_URL, '/');
	$cleanPath = '/' . ltrim($path, '/');

	if ($path === '') {
		return $base;
	}

	return $base . $cleanPath;
}

// Function untuk selamatkan output HTML
function e($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Function untuk redirect ke halaman lain
function redirect_to($path)
{
	header('Location: ' . app_url($path));
	exit();
}

// Function untuk pastikan user sudah login
function ensure_logged_in()
{
	$userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

	if ($userId <= 0) {
		redirect_to('/auth/login.php');
	}
}

// Function untuk semak role user
function require_role($requiredRole)
{
	ensure_logged_in();

	$currentRole = isset($_SESSION['role']) ? (string) $_SESSION['role'] : '';
	if ($currentRole !== $requiredRole) {
		redirect_to('/auth/login.php');
	}
}

// Function untuk ambil user_id semasa
function current_user_id()
{
	return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
}

// Function untuk rapikan nilai gender dari form
function normalize_gender($gender)
{
	$gender = strtolower(trim((string) $gender));
	$allowedGender = ['male', 'female', 'other'];

	if (in_array($gender, $allowedGender, true)) {
		return $gender;
	}

	return '';
}

