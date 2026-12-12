<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$page = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>CalmSpace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style_banner.css?v=3" rel="stylesheet">
  <style>
    .portal-floating {
      border-radius: 28px;
      box-shadow: 0 22px 55px rgba(41, 69, 56, 0.12);
      animation: portalFloat 6s ease-in-out infinite;
      will-change: transform;
    }
    .caption-floating {
      box-shadow: 0 14px 30px rgba(41, 69, 56, 0.14);
      animation: captionFloat 4s ease-in-out infinite;
      will-change: transform;
    }
    .balance-slide-out {
      display: inline-block;
      overflow: hidden;
      animation: slideFromSide 1.1s cubic-bezier(0.22, 1, 0.36, 1) both;
      will-change: transform, opacity;
    }
    .banner-text-anim {
      display: inline-block;
      animation: textSideReveal 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
      will-change: transform, opacity;
    }
    .banner-text-delay-1 { animation-delay: 0.12s; }
    .banner-text-delay-2 { animation-delay: 0.24s; }
    .banner-text-delay-3 { animation-delay: 0.36s; }
    .banner-text-delay-4 { animation-delay: 0.48s; }
    @keyframes textSideReveal {
      0% {
        opacity: 0;
        transform: translateX(36px);
      }
      100% {
        opacity: 1;
        transform: translateX(0);
      }
    }
    @keyframes slideFromSide {
      0% {
        opacity: 0;
        transform: translateX(48px);
      }
      100% {
        opacity: 1;
        transform: translateX(0);
      }
    }
    @keyframes portalFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-9px); }
    }
    @keyframes captionFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-6px); }
    }
    @media (prefers-reduced-motion: reduce) {
      .portal-floating, .caption-floating, .balance-slide-out, .banner-text-anim { animation: none; }
    }
  </style>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">
    <div class="brand-mark" style="width:55px;height:55px;min-width:55px;min-height:55px;overflow:hidden;flex-shrink:0;">
      <img src="/CalmSpace_WEB/img/logo.jpg" alt="CalmSpace Logo" style="width:100%;height:100%;object-fit:cover;display:block;">
    </div>
    <span><strong>CalmSpace<span class="brand-dot"></span></strong><small>DIGITAL WELLBEING &amp; PRODUCTIVITY HUB</small></span>
  </a>
  <nav class="main-nav">
    <a class="<?= $page==='index.php'?'active':'' ?>" href="index.php">◴ Focus &amp; Breathing Studio</a>
    <a class="<?= $page==='journal.php'?'active':'' ?>" href="journal.php">☻ Mood &amp; Stress Journal</a>
    <a class="<?= $page==='coach.php'?'active':'' ?>" href="coach.php">▣ AI Self-Care Coach</a>
    <a class="<?= $page==='reports.php'?'active':'' ?>" href="reports.php">◔ Laporan SDG 3</a>
  </nav>
  
<?php if (!empty($_SESSION['user_id'])): ?>
<div class="profile-dropdown">
    <button class="profile-trigger" type="button"
            onclick="this.parentElement.classList.toggle('show')">
        <span class="profile-avatar">♧</span>
        <span class="profile-info">
            <strong><?= htmlspecialchars($_SESSION['user_nama'] ?? 'Pengguna') ?></strong>
            <small>My Account</small>
        </span>
        <span class="profile-arrow">⌄</span>
    </button>

    <div class="profile-menu">
        <div class="profile-menu-heading">Akun Saya</div>
        <a href="profile.php"> 
            <span>♙</span> Profil Saya
        </a>
        <a href="logout_user.php"
           onclick="return confirm('Yakin ingin keluar dari CalmSpace?')">
            <span>↪</span> Keluar dari Akun
        </a>
    </div>
</div>
<?php endif; ?>

  <button class="eye-nav" id="eyeNav">◉ Istirahat Mata (20–20–20)</button>

</header>

<?php if ($page === 'index.php'): ?>
<section class="welcome-banner portal-floating" aria-label="Selamat datang di CalmSpace">
  <div class="welcome-banner-content">
    <span class="welcome-kicker"><span class="welcome-kicker-dot"></span> <span class="banner-text-anim">YOUR SPACE TO RESET &amp; RECHARGE</span></span>
    <h1><span class="banner-text-anim banner-text-delay-1">Take a Moment,</span><br><span class="balance-slide-out">Find Your Balance.</span></h1>
    <p><span class="banner-text-anim banner-text-delay-2">Luangkan waktu sejenak untuk bernapas, fokus, dan membangun kebiasaan digital yang lebih sehat bersama CalmSpace.</span></p>
    <a class="welcome-cta" href="#main-content"><span class="banner-text-anim banner-text-delay-3">Mulai Jelajahi <span aria-hidden="true">→</span></span></a>
    <div class="welcome-note"><span aria-hidden="true">✦</span> <span class="banner-text-anim banner-text-delay-4">Small steps, better wellbeing.</span></div>
  </div>
  <div class="welcome-banner-art" aria-hidden="true">
    <div class="art-glow"></div><div class="art-orbit art-orbit-one"></div><div class="art-orbit art-orbit-two"></div>
    <div class="art-leaf leaf-one"></div><div class="art-leaf leaf-two"></div><div class="art-sun"></div>
    <div class="art-stone stone-one"></div><div class="art-stone stone-two"></div>
    <div class="art-caption caption-floating"><span>☁</span><div><strong class="banner-text-anim banner-text-delay-2">Breathe in.</strong><small class="banner-text-anim banner-text-delay-3">Let the moment slow down.</small></div></div>
  </div>
</section>
<?php endif; ?>

<main id="main-content" class="container-fluid page-wrap">