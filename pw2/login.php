<?php
// Fail ini hanya redirect ke halaman login sebenar
require_once __DIR__ . '/config/db_connection.php';

redirect_to('/auth/login.php');