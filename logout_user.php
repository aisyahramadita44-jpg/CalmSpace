<?php
session_start();

// Hanya menghapus sesi pengguna.
// Sesi admin tidak ikut dihapus.
unset(
    $_SESSION['user_id'],
    $_SESSION['user_nama'],
    $_SESSION['user_username'],
    $_SESSION['user_email']
);

session_regenerate_id(true);

header('Location: login_user.php');
exit;