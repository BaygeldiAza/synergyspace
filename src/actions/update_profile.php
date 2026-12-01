<?php
require_once __DIR__ . '/../includes/auth_check.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../profile/edit.php');
    exit;
}

// The current profile editor processes updates in profile/edit.php.
// Keep this legacy endpoint from applying a second, inconsistent update path.
$_SESSION['profile_error'] = 'Please update your profile using the profile editor.';
header('Location: ../profile/index.php');
exit;
