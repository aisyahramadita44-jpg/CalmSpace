<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, nama, username, email, password_hash
         FROM users
         WHERE username = ? OR email = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "ss", $identity, $identity);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result(
        $stmt,
        $id,
        $nama,
        $username,
        $email,
        $passwordHash
    );

    if (mysqli_stmt_fetch($stmt) &&
        password_verify($password, $passwordHash)) {

        mysqli_stmt_close($stmt);

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$id;
        $_SESSION['user_nama'] = $nama;
        $_SESSION['user_username'] = $username;
        $_SESSION['user_email'] = $email;

        header('Location: index.php');
        exit;
    }

    mysqli_stmt_close($stmt);
    $error = 'Username/email atau password tidak sesuai.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pengguna - CalmSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/login_portal.css?v=10" rel="stylesheet">
</head>
<body class="login-page">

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
    <a href="portal.php" class="top-login-btn top-login-btn--ghost">← Portal</a>
</header>

<div class="login-wrap">
    <div class="card">
        <h1>CalmSpace</h1>
        <p>Selamat datang kembali. Silakan masuk ke akunmu.</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="login_identity">Username atau Email</label>
            <input type="text" id="login_identity" name="identity" required>

            <label for="login_password">Password</label>
            <div class="password-field">
                <input type="password" id="login_password" name="password" required>
                <button type="button" class="toggle-password" data-target="login_password" aria-label="Tampilkan password">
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

            <button type="submit">Login</button>
        </form>

        <div class="link">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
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