<?php
declare(strict_types=1);
session_start();

/* =========================================
   1. CEK LOGIN ADMIN
========================================= */
if (empty($_SESSION['calmspace_admin'])) {
    header('Location: login.php');
    exit;
}

require dirname(__DIR__) . '/config/koneksi.php';

/* =========================================
   2. FUNGSI KEAMANAN DAN EMAIL
========================================= */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$csrf = $_SESSION['csrf_token'];

$flashSuccess = '';
$flashError = '';

function e($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function sensorEmail(string $email): string
{
    $parts = explode('@', $email, 2);

    if (count($parts) !== 2) {
        return '***';
    }

    $nama = $parts[0];
    $domain = $parts[1];

    return substr($nama, 0, 1) . '****@' . $domain;
}

/* =========================================
   3. PROSES AKSI ADMIN
========================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $postedToken = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($csrf, $postedToken)) {
        $flashError = 'Token keamanan tidak valid. Muat ulang halaman.';
    } else {

        $action = (string)($_POST['action'] ?? '');
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0 && $action === 'delete_mood') {

            $stmt = mysqli_prepare(
                $conn,
                "DELETE FROM mood_entries WHERE id = ?"
            );

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'i', $id);

                if (mysqli_stmt_execute($stmt)) {
                    $flashSuccess = 'Catatan jurnal mood berhasil dihapus.';
                } else {
                    $flashError = 'Gagal menghapus catatan jurnal mood.';
                }

                mysqli_stmt_close($stmt);
            }

        } elseif ($id > 0 && $action === 'delete_focus') {

            $stmt = mysqli_prepare(
                $conn,
                "DELETE FROM focus_sessions WHERE id = ?"
            );

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'i', $id);

                if (mysqli_stmt_execute($stmt)) {
                    $flashSuccess = 'Riwayat sesi fokus berhasil dihapus.';
                } else {
                    $flashError = 'Gagal menghapus riwayat sesi fokus.';
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

/* =========================================
   4. KONFIGURASI OLLAMA LOCAL AI
========================================= */
$ollamaUrl = 'http://127.0.0.1:11434/api/tags';
$modelName = 'qwen2.5:1.5b';

$ollamaAvailable = false;
$modelInstalled = false;
$ollamaMessage = 'Ollama tidak terhubung.';

if (function_exists('curl_init')) {

    $ch = curl_init($ollamaUrl);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT => 4,
        CURLOPT_HTTPGET => true
    ]);

    $response = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response !== false && $httpCode === 200) {

        $ollamaAvailable = true;
        $ollamaData = json_decode($response, true);

        if (is_array($ollamaData) && !empty($ollamaData['models'])) {

            foreach ($ollamaData['models'] as $model) {

                $installedName = (string)($model['name'] ?? '');

                if (
                    $installedName === $modelName ||
                    strpos($installedName, $modelName . ':') === 0
                ) {
                    $modelInstalled = true;
                    break;
                }
            }
        }

        $ollamaMessage = $modelInstalled
            ? 'Ollama dan model AI berhasil terhubung.'
            : 'Ollama aktif, tetapi model AI belum ditemukan.';
    }

} else {
    $ollamaMessage = 'Ekstensi cURL PHP belum aktif.';
}

/* =========================================
   5. STATISTIK DATABASE
========================================= */
$totalFocusMinutes = 0;
$totalSessions = 0;
$totalMoods = 0;
$totalBreaks = 0;
$totalUsers = 0;
$avgStress = null;

$queries = [
    'focus_minutes' => "
        SELECT COALESCE(SUM(duration_minutes), 0) AS total
        FROM focus_sessions
        WHERE session_type = 'focus'
    ",
    'sessions' => "
        SELECT COUNT(*) AS total FROM focus_sessions
    ",
    'moods' => "
        SELECT COUNT(*) AS total FROM mood_entries
    ",
    'stress' => "
        SELECT ROUND(AVG(stress_level), 1) AS total
        FROM mood_entries
    ",
    'breaks' => "
        SELECT COUNT(*) AS total FROM eye_breaks
    ",
    'users' => "
        SELECT COUNT(*) AS total FROM users
    "
];

$result = mysqli_query($conn, $queries['focus_minutes']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalFocusMinutes = (int)($row['total'] ?? 0);
}

$result = mysqli_query($conn, $queries['sessions']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalSessions = (int)($row['total'] ?? 0);
}

$result = mysqli_query($conn, $queries['moods']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalMoods = (int)($row['total'] ?? 0);
}

$result = mysqli_query($conn, $queries['stress']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $avgStress = $row['total'] ?? null;
}

$result = mysqli_query($conn, $queries['breaks']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalBreaks = (int)($row['total'] ?? 0);
}

$result = mysqli_query($conn, $queries['users']);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalUsers = (int)($row['total'] ?? 0);
}

/* =========================================
   6. DATA USERS
========================================= */
$userList = mysqli_query(
    $conn,
    "SELECT id, nama, username, email, created_at
     FROM users
     ORDER BY created_at DESC
     LIMIT 100"
);

/* =========================================
   7. PENCARIAN JURNAL MOOD
========================================= */
$search = trim((string)($_GET['q'] ?? ''));

if ($search !== '') {

    $like = '%' . $search . '%';

    $stmtMood = mysqli_prepare(
        $conn,
        "SELECT id, mood, stress_level, note, created_at
         FROM mood_entries
         WHERE mood LIKE ? OR note LIKE ?
         ORDER BY created_at DESC
         LIMIT 50"
    );

    if ($stmtMood) {
        mysqli_stmt_bind_param($stmtMood, 'ss', $like, $like);
        mysqli_stmt_execute($stmtMood);
        $moodList = mysqli_stmt_get_result($stmtMood);
    } else {
        $moodList = false;
    }

} else {

    $moodList = mysqli_query(
        $conn,
        "SELECT id, mood, stress_level, note, created_at
         FROM mood_entries
         ORDER BY created_at DESC
         LIMIT 50"
    );
}

/* =========================================
   8. RIWAYAT SESI FOKUS
========================================= */
$focusList = mysqli_query(
    $conn,
    "SELECT id, session_type, duration_minutes, completed, created_at
     FROM focus_sessions
     ORDER BY created_at DESC
     LIMIT 20"
);

?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard - CalmSpace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="admin.css?v=2">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a class="brand" href="index.php">

            <div class="brand-logo">
                <img
                    src="/CalmSpace_WEB/img/logo.jpg"
                    alt="CalmSpace"
                    onerror="this.style.display='none';this.parentNode.textContent='🌿';"
                >
            </div>

            <div>
                <strong>CalmSpace</strong>
                <small>ADMIN PANEL</small>
            </div>

        </a>

        <div class="nav-group">

            <div class="nav-label">MENU UTAMA</div>

            <a class="nav-item active" href="#ringkasan">
                📊 Ringkasan &amp; Statistik
            </a>

            <a class="nav-item" href="#data-users">
                👥 Data Users
            </a>

            <a class="nav-item" href="#jurnal-mood">
                📝 Kelola Jurnal Mood
            </a>

            <a class="nav-item" href="#sesi-fokus">
                ⏱ Riwayat Sesi Fokus
            </a>

            <a class="nav-item" href="#pengaturan-ai">
                🤖 Konfigurasi CalmSpace AI
            </a>

        </div>

        <div class="nav-group">

            <div class="nav-label">HALAMAN PUBLIK</div>

            <a class="nav-item" href="../index.php" target="_blank">
                ↗ Focus &amp; Breathing Studio
            </a>

            <a class="nav-item" href="../journal.php" target="_blank">
                ↗ Mood &amp; Stress Journal
            </a>

            <a class="nav-item" href="../coach.php" target="_blank">
                ↗ AI Self-Care Coach
            </a>

            <a class="nav-item" href="../reports.php" target="_blank">
                ↗ Laporan SDG 3
            </a>

        </div>

        <div class="sidebar-footer">

            <div style="font-size:12px;color:#62727c;padding:0 6px;">
                Login sebagai:
                <strong><?= e($_SESSION['calmspace_admin']) ?></strong>
            </div>

            <a class="btn-logout" href="logout.php">
                Keluar dari Admin
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main" id="ringkasan">

        <header class="topbar">

            <div>
                <span class="eyebrow">
                    SDG 3 · GOOD HEALTH AND WELL-BEING
                </span>

                <h1>Dashboard Administrator CalmSpace</h1>
            </div>

            <div class="status-badges">

                <span class="pill">
                    <i class="dot"></i>
                    MySQL Terhubung
                </span>

                <span class="pill">

                    <?php if ($ollamaAvailable && $modelInstalled): ?>
                        <i class="dot"></i>
                        AI Coach: Ollama Aktif
                    <?php elseif ($ollamaAvailable): ?>
                        <i class="dot warn"></i>
                        AI Coach: Model Belum Terpasang
                    <?php else: ?>
                        <i class="dot off"></i>
                        AI Coach: Ollama Tidak Terhubung
                    <?php endif; ?>

                </span>

            </div>

        </header>

        <!-- NOTIFIKASI -->
        <?php if ($flashSuccess !== ''): ?>
            <div class="alert ok"><?= e($flashSuccess) ?></div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="alert err"><?= e($flashError) ?></div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <section class="stats-grid">

            <article class="stat-card">
                <span>Total Pengguna</span>
                <strong><?= $totalUsers ?></strong>
                <small>Akun terdaftar CalmSpace</small>
            </article>

            <article class="stat-card">
                <span>Total Waktu Fokus</span>
                <strong><?= $totalFocusMinutes ?>m</strong>
                <small>Dari <?= $totalSessions ?> sesi tercatat</small>
            </article>

            <article class="stat-card">
                <span>Entri Jurnal Mood</span>
                <strong><?= $totalMoods ?></strong>
                <small>Catatan pengguna</small>
            </article>

            <article class="stat-card">
                <span>Rata-rata Tingkat Stres</span>
                <strong>
                    <?= $avgStress === null ? '—' : e($avgStress) ?>/10
                </strong>
                <small>Indikator kesejahteraan pengguna</small>
            </article>

            <article class="stat-card">
                <span>Jeda Istirahat Mata</span>
                <strong><?= $totalBreaks ?></strong>
                <small>Aturan 20-20-20 selesai</small>
            </article>

        </section>

        <!-- DATA USERS -->
        <section class="panel" id="data-users">

            <div class="panel-head">
                <div>
                    <h2>Data Pengguna CalmSpace</h2>
                    <p class="muted-text">
                        Informasi akun pengguna yang telah mendaftar.
                    </p>
                </div>

                <span class="chip type">
                    <?= $totalUsers ?> Pengguna
                </span>
            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Tanggal Bergabung</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!$userList || mysqli_num_rows($userList) === 0): ?>

                        <tr>
                            <td colspan="5" style="text-align:center;padding:24px;color:#87939d;">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php $nomor = 1; ?>

                        <?php while ($u = mysqli_fetch_assoc($userList)): ?>

                            <tr>

                                <td><?= $nomor++ ?></td>

                                <td>
                                    <strong><?= e($u['nama']) ?></strong>
                                </td>

                                <td><?= e($u['username']) ?></td>

                                <td>
                                    <span class="chip type">
                                        <?= e(sensorEmail((string)$u['email'])) ?>
                                    </span>
                                </td>

                                <td style="white-space:nowrap;color:#7b8894;font-size:12px;">
                                    <?= !empty($u['created_at'])
                                        ? date('d M Y', strtotime((string)$u['created_at']))
                                        : '—'
                                    ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p class="ai-note">
                Email asli tetap tersimpan di database.
                Dashboard hanya menampilkan email yang telah disensor.
            </p>

        </section>

        <div class="grid-2">

            <!-- JURNAL MOOD -->
            <section class="panel" id="jurnal-mood">

                <div class="panel-head">
                    <h2>Catatan Mood &amp; Stress Journal</h2>

                    <form class="search-form" method="get">

                        <input
                            type="text"
                            name="q"
                            value="<?= e($search) ?>"
                            placeholder="Cari mood atau catatan..."
                        >

                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>

                        <?php if ($search !== ''): ?>
                            <a class="btn btn-soft" href="index.php">
                                Reset
                            </a>
                        <?php endif; ?>

                    </form>
                </div>

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>Suasana Hati</th>
                                <th>Stres</th>
                                <th>Catatan</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!$moodList || mysqli_num_rows($moodList) === 0): ?>

                            <tr>
                                <td colspan="5" style="text-align:center;padding:24px;color:#87939d;">
                                    Belum ada data jurnal mood.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php while ($m = mysqli_fetch_assoc($moodList)): ?>

                                <?php $stressVal = (int)$m['stress_level']; ?>

                                <tr>

                                    <td><strong><?= e($m['mood']) ?></strong></td>

                                    <td>
                                        <span class="chip <?= $stressVal >= 7 ? 'high' : '' ?>">
                                            <?= $stressVal ?>/10
                                        </span>
                                    </td>

                                    <td class="note-cell">
                                        <?= nl2br(e($m['note'] ?: '—')) ?>
                                    </td>

                                    <td style="white-space:nowrap;color:#7b8894;font-size:12px;">
                                        <?= date('d M Y, H:i', strtotime((string)$m['created_at'])) ?>
                                    </td>

                                    <td>

                                        <form method="post" onsubmit="return confirm('Hapus catatan jurnal ini?');">

                                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                            <input type="hidden" name="action" value="delete_mood">
                                            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">

                                            <button class="btn btn-danger" type="submit">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <div>

                <!-- PENGATURAN AI -->
                <section class="panel" id="pengaturan-ai">

                    <div class="panel-head">
                        <h2>Pengaturan CalmSpace AI</h2>
                    </div>

                    <p class="muted-text">
                        CalmSpace menggunakan kecerdasan buatan lokal
                        melalui Ollama tanpa OpenAI API Key.
                    </p>

                    <div class="ai-status-card">

                        <div class="ai-status-title">
                            🤖 Ollama Local AI
                        </div>

                        <div class="ai-info-row">
                            <span>Nama Model</span>
                            <strong>Qwen 2.5 : 1.5B</strong>
                        </div>

                        <div class="ai-info-row">
                            <span>Model ID</span>
                            <strong>qwen2.5:1.5b</strong>
                        </div>

                        <div class="ai-info-row">
                            <span>OpenAI API Key</span>
                            <strong>Tidak diperlukan</strong>
                        </div>

                        <div class="ai-info-row">
                            <span>Server AI</span>
                            <strong>127.0.0.1:11434</strong>
                        </div>

                        <div class="ai-info-row">
                            <span>Status Ollama</span>
                            <strong><?= $ollamaAvailable ? 'Terhubung' : 'Tidak terhubung' ?></strong>
                        </div>

                        <div class="ai-info-row">
                            <span>Status Model</span>
                            <strong><?= $modelInstalled ? 'Terpasang' : 'Belum ditemukan' ?></strong>
                        </div>

                        <?php if ($ollamaAvailable && $modelInstalled): ?>

                            <div class="ai-message success">
                                ✓ <?= e($ollamaMessage) ?>
                            </div>

                        <?php elseif ($ollamaAvailable): ?>

                            <div class="ai-message warning">
                                ⚠ <?= e($ollamaMessage) ?>
                                <br>
                                Periksa model menggunakan perintah:
                                <code>ollama list</code>
                            </div>

                        <?php else: ?>

                            <div class="ai-message error">
                                ✕ <?= e($ollamaMessage) ?>
                                <br>
                                Pastikan aplikasi Ollama sedang berjalan.
                            </div>

                        <?php endif; ?>

                    </div>

                    <p class="ai-note">
                        Status ini memeriksa Ollama pada komputer yang menjalankan PHP.
                        Jika CalmSpace dihosting di InfinityFree, 127.0.0.1
                        mengarah ke server hosting, bukan laptop pengguna.
                    </p>

                </section>

                <!-- RIWAYAT FOKUS -->
                <section class="panel" id="sesi-fokus">

                    <div class="panel-head">
                        <h2>Riwayat Sesi Fokus Terbaru</h2>
                    </div>

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Durasi</th>
                                    <th>Waktu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if (!$focusList || mysqli_num_rows($focusList) === 0): ?>

                                <tr>
                                    <td colspan="4" style="text-align:center;padding:20px;color:#87939d;">
                                        Belum ada sesi fokus tercatat.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php while ($f = mysqli_fetch_assoc($focusList)): ?>

                                    <tr>

                                        <td>
                                            <span class="chip type">
                                                <?= e(ucfirst((string)$f['session_type'])) ?>
                                            </span>
                                        </td>

                                        <td><?= (int)$f['duration_minutes'] ?> menit</td>

                                        <td style="white-space:nowrap;color:#7b8894;font-size:12px;">
                                            <?= date('d M, H:i', strtotime((string)$f['created_at'])) ?>
                                        </td>

                                        <td>

                                            <form method="post" onsubmit="return confirm('Hapus riwayat sesi ini?');">

                                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                                <input type="hidden" name="action" value="delete_focus">
                                                <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

                                                <button class="btn btn-danger" type="submit">
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </section>

            </div>

        </div>

    </main>

</div>

<script>
document.querySelectorAll('.sidebar .nav-item[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function () {
        document.querySelectorAll('.sidebar .nav-item[href^="#"]').forEach(function (item) {
            item.classList.remove('active');
        });
        link.classList.add('active');
    });
});
</script>

</body>
</html>