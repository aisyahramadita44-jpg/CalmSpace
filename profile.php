<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth_user.php';
require_once __DIR__ . '/config/koneksi.php';

$pageTitle = 'Akun Saya';

$userId = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT nama, username, email, created_at
     FROM users
     WHERE id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    session_destroy();
    header('Location: login_user.php');
    exit;
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$initial = strtoupper(substr($user['nama'], 0, 1));

$joinDate = date(
    'd F Y',
    strtotime($user['created_at'])
);

require __DIR__ . '/includes/header.php';
?>

<style>
.profile-page {
    max-width: 1050px;
    margin: 35px auto;
    padding: 0 20px 50px;
    color: #294c3b;
}

.profile-heading {
    margin-bottom: 25px;
}

.profile-heading h2 {
    font-size: 25px;
    font-weight: 800;
    color: #294c3b;
    margin-bottom: 7px;
}

.profile-heading p {
    color: #829488;
    font-size: 13px;
}

.profile-card {
    background: #fffdf8;
    border: 1px solid #e4ebe3;
    border-radius: 23px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(41,76,59,.06);
}

.profile-cover {
    height: 125px;
    background: linear-gradient(120deg, #dceade, #a9c7ae, #e8f0e5);
}

.profile-main {
    padding: 0 32px 28px;
}

.profile-avatar-large {
    width: 95px;
    height: 95px;
    margin-top: -48px;
    border: 5px solid #fffdf8;
    border-radius: 50%;
    background: #e5f0e6;
    display: grid;
    place-items: center;
    color: #397b68;
    font-size: 38px;
    font-weight: 800;
    position: relative;
}

.profile-user-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 12px;
}

.profile-user-heading h3 {
    margin: 0;
    font-size: 21px;
    font-weight: 800;
}

.profile-user-heading p {
    margin: 5px 0 0;
    color: #829488;
    font-size: 13px;
}

.member-status {
    padding: 8px 14px;
    background: #eaf3eb;
    color: #397b68;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.profile-divider {
    height: 1px;
    background: #edf0e9;
    margin: 25px 0;
}

.info-title {
    font-size: 15px;
    font-weight: 800;
    margin-bottom: 18px;
}

.profile-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.profile-info-item {
    padding: 17px;
    border: 1px solid #e8eee7;
    border-radius: 14px;
    background: #fbfcf8;
}

.profile-info-item span {
    display: block;
    color: #829488;
    font-size: 11px;
    margin-bottom: 8px;
}

.profile-info-item strong {
    display: block;
    color: #355b49;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.profile-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.profile-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.profile-btn.back {
    background: #eaf2e9;
    color: #397b68;
}

.profile-btn.logout {
    background: #fbefec;
    color: #b66a5e;
}

.profile-btn:hover {
    filter: brightness(.96);
}

@media(max-width: 600px) {
    .profile-main {
        padding: 0 18px 22px;
    }

    .profile-info-grid {
        grid-template-columns: 1fr;
    }

    .profile-user-heading {
        align-items: flex-start;
    }
}
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h2>Akun Saya</h2>
        <p>Kelola dan lihat informasi akun CalmSpace milikmu.</p>
    </div>

    <section class="profile-card">

        <div class="profile-cover"></div>

        <div class="profile-main">

            <div class="profile-avatar-large">
                <?= e($initial) ?>
            </div>

            <div class="profile-user-heading">
                <div>
                    <h3><?= e($user['nama']) ?></h3>
                    <p>@<?= e($user['username']) ?></p>
                </div>

                <span class="member-status">
                    ● Member CalmSpace
                </span>
            </div>

            <div class="profile-divider"></div>

            <h4 class="info-title">Informasi Pribadi</h4>

            <div class="profile-info-grid">

                <div class="profile-info-item">
                    <span>Nama Lengkap</span>
                    <strong><?= e($user['nama']) ?></strong>
                </div>

                <div class="profile-info-item">
                    <span>Username</span>
                    <strong><?= e($user['username']) ?></strong>
                </div>

                <div class="profile-info-item">
                    <span>Alamat Email</span>
                    <strong><?= e($user['email']) ?></strong>
                </div>

                <div class="profile-info-item">
                    <span>Tanggal Bergabung</span>
                    <strong><?= e($joinDate) ?></strong>
                </div>

            </div>

            <div class="profile-actions">
                <a href="index.php" class="profile-btn back">
                    ← Kembali ke Dashboard
                </a>

                <a href="logout_user.php"
                   class="profile-btn logout"
                   onclick="return confirm('Yakin ingin keluar dari akun CalmSpace?')">
                    ↪ Logout
                </a>
            </div>

        </div>
    </section>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
