<?php
declare(strict_types=1);
session_start();

require dirname(__DIR__) . '/config/koneksi.php';

if (!empty($_SESSION['calmspace_admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, nama, username, password
             FROM admins
             WHERE username = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['calmspace_admin'] = $admin['username'];
            $_SESSION['calmspace_admin_id'] = (int)$admin['id'];
            $_SESSION['calmspace_admin_nama'] = $admin['nama'];

            header('Location: index.php');
            exit;

        } else {
            $error = 'Username atau kata sandi admin tidak sesuai.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - CalmSpace.app</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{box-sizing:border-box}

        body{
            margin:0;
            min-height:100vh;
            display:grid;
            place-items:center;
            padding:20px;
            font-family:'DM Sans',Arial,sans-serif;
            color:#29394a;
            background:
            radial-gradient(ellipse at 12% 10%,rgba(226,219,249,.45),transparent 35%),
            radial-gradient(ellipse at 88% 85%,rgba(250,231,218,.45),transparent 35%),
            #f5f8f5;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:#fffefa;
            border:1px solid #e6e4ee;
            border-radius:26px;
            padding:34px 30px;
            box-shadow:0 16px 40px rgba(54,61,83,.08);
        }

        .brand-row{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:22px;
        }

        .brand-badge{
            width:48px;
            height:48px;
            border-radius:15px;
            display:grid;
            place-items:center;
            background:linear-gradient(145deg,#1bb99a,#397b68);
            color:#fff;
            font-size:24px;
            box-shadow:0 6px 15px rgba(27,121,96,.22);
        }

        .brand-row strong{
            display:block;
            font-size:22px;
            color:#263f35;
        }

        .brand-row span{color:#65917f}

        .brand-row small{
            display:block;
            font-size:11px;
            color:#7b8795;
            margin-top:2px;
        }

        h1{
            margin:0 0 6px;
            font-size:21px;
            color:#263f35;
        }

        p.sub{
            margin:0 0 22px;
            font-size:13px;
            color:#7b8795;
            line-height:1.5;
        }

        .alert{
            background:#fdf0ed;
            border:1px solid #f4cbc2;
            color:#b24b39;
            padding:11px 14px;
            border-radius:12px;
            font-size:13px;
            margin-bottom:16px;
        }

        label{
            display:block;
            font-size:12px;
            font-weight:700;
            color:#465a54;
            margin-bottom:6px;
        }

        input{
            width:100%;
            padding:12px 14px;
            border:1px solid #dce5e1;
            border-radius:13px;
            font:inherit;
            font-size:14px;
            background:#fff;
            margin-bottom:16px;
            outline:none;
        }

        input:focus{
            border-color:#648f7d;
            box-shadow:0 0 0 3px #e8f3ee;
        }

        button{
            width:100%;
            padding:13px;
            border:0;
            border-radius:14px;
            cursor:pointer;
            background:linear-gradient(135deg,#385c4c,#277965);
            color:#fff;
            font:inherit;
            font-size:14px;
            font-weight:700;
            box-shadow:0 8px 18px rgba(41,81,62,.18);
        }

        button:hover{filter:brightness(1.04)}

        .back-link{
            display:block;
            text-align:center;
            margin-top:18px;
            font-size:12px;
            color:#648f7d;
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>

<body>

<form class="login-card" method="post" autocomplete="off">

    <div class="brand-row">
        <div class="brand-badge">🌿</div>
        <div>
            <strong>CalmSpace<span>.app</span></strong>
            <small>ADMIN CONTROL PANEL</small>
        </div>
    </div>

    <h1>Masuk ke Panel Admin</h1>

    <p class="sub">
        Kelola jurnal suasana hati, statistik sesi fokus,
        dan konfigurasi CalmSpace.
    </p>

    <?php if ($error !== ''): ?>
        <div class="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <label for="username">Username Admin</label>
    <input
        type="text"
        id="username"
        name="username"
        required
        autofocus
        placeholder="Masukkan username"
        value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <label for="password">Kata Sandi</label>
    <input
        type="password"
        id="password"
        name="password"
        required
        placeholder="Masukkan kata sandi"
    >

    <button type="submit">Masuk ke Dashboard</button>

    <a class="back-link" href="../index.php">
        ← Kembali ke Website Utama
    </a>

</form>

</body>
</html>
