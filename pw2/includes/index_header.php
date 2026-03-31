<?php
// Jika page tidak set title, guna nama aplikasi
if (!isset($pageTitle) || trim((string) $pageTitle) === '') {
	$pageTitle = APP_NAME;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e((string) $pageTitle) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= e(app_url('/css/index/index_header.css')) ?>">
</head>
<body>

