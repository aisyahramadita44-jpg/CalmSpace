<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($nama === '' || $username === '' || $email === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $error = 'Username harus 3–30 karakter, hanya huruf, angka, dan underscore.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = 'Username atau email sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, username, email, password_hash)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert,
                "ssss",
                $nama,
                $username,
                $email,
                $hash
            );

            if (mysqli_stmt_execute($insert)) {
                $success = 'Pendaftaran berhasil! Silakan login.';
            } else {
                $error = 'Pendaftaran gagal. Silakan coba kembali.';
            }

            mysqli_stmt_close($insert);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - CalmSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/login_portal.css?v=10" rel="stylesheet">
    <style>
        .success {
            padding: 11px;
            border-radius: 9px;
            background: #eaf7ee;
            color: #287344;
            font-size: 13px;
            margin-bottom: 12px;
        }
        .error {
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<img src="img/logo.jpg" alt="" class="bg-logo" aria-hidden="true">

<header class="portal-topbar">
    <a class="portal-brand" href="portal.php">
        <span class="portal-brand-icon">
            <img src="img/logo.jpg" alt="CalmSpace">
        </span>
        <span class="portal-brand-text">
            <span class="portal-brand-title">CalmSpace</span>
            <span class="portal-brand-sub">DIGITAL WELLBEING &amp; PRODUCTIVITY HUB</span>
        </span>
    </a>
    <a href="login_user.php" class="top-login-btn top-login-btn--ghost">Login</a>
</header>

<div class="login-wrap">
    <div class="card">
        <h1>CalmSpace</h1>
        <p>Buat akun untuk memulai perjalanan digital yang lebih seimbang.</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="reg_nama">Nama Lengkap</label>
            <input type="text" id="reg_nama" name="nama" required
                   value="<?= htmlspecialchars($nama ?? '') ?>">

            <label for="reg_username">Username</label>
            <input type="text" id="reg_username" name="username" required
                   value="<?= htmlspecialchars($username ?? '') ?>">

            <label for="reg_email">Email</label>
            <input type="email" id="reg_email" name="email" required
                   value="<?= htmlspecialchars($email ?? '') ?>">

            <label for="reg_password">Password</label>
            <div class="password-field">
                <input type="password" id="reg_password" name="password" required>
                <button type="button" class="toggle-password" data-target="reg_password" aria-label="Tampilkan password">
                    <svg class="icon-eye-off" viewBox="0 0 24 24">
                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"/>
                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                        <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                        <line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                    <svg class="icon-eye" viewBox="0 0 24 24" style="display:none;">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <label for="reg_confirm_password">Konfirmasi Password</label>
            <div class="password-field">
                <input type="password" id="reg_confirm_password" name="confirm_password" required>
                <button type="button" class="toggle-password" data-target="reg_confirm_password" aria-label="Tampilkan password">
                    <svg class="icon-eye-off" viewBox="0 0 24 24">
                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"/>
                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                        <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                        <line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                    <svg class="icon-eye" viewBox="0 0 24 24" style="display:none;">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <button type="submit">Buat Akun</button>
        </form>

        <div class="link">
            Sudah punya akun? <a href="login_user.php">Login</a>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;

        const showText = input.type === 'password';
        input.type = showText ? 'text' : 'password';

        const eyeOff = btn.querySelector('.icon-eye-off');
        const eyeOn = btn.querySelector('.icon-eye');
        if (eyeOff && eyeOn) {
            eyeOff.style.display = showText ? 'none' : 'block';
            eyeOn.style.display = showText ? 'block' : 'none';
        }
        btn.setAttribute('aria-label', showText ? 'Sembunyikan password' : 'Tampilkan password');
    });
});
</script>
</body>
</html>