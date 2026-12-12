<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/portal.php';
    exit;
}

require_once __DIR__ . '/includes/auth_user.php';

require_once __DIR__ . '/includes/statistik.php';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="assets/css/calmspace.css">

<?php
require __DIR__ . '/includes/dashboard-stats.php';
require __DIR__ . '/includes/focus-sound.php';
require __DIR__ . '/includes/breathing.php';
require __DIR__ . '/includes/calm-tools.php';
?>

<script src="assets/js/calmspace.js" defer></script>
<script src="assets/js/pomodoro-duration.js" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>