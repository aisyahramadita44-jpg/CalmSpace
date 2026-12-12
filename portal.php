<?php
declare(strict_types=1);
session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal - CalmSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/login_portal.css?v=12" rel="stylesheet">
    <style>
        .portal-copy {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .portal-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
            background: transparent !important;
            color: #2f6858;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .portal-hero-title {
            margin: 0 0 14px;
            font-size: clamp(32px, 4.4vw, 50px);
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: #1f3a2e;
        }
        .portal-hero-desc {
            margin: 0 0 24px;
            max-width: 520px;
            font-size: 15px;
            line-height: 1.65;
            color: #4f6359;
        }
        .portal-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }
        .portal-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 24px;
            border-radius: 13px;
            background: #397b68;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(57, 123, 104, 0.22);
        }
        .portal-cta:hover {
            background: #2f6858;
        }
        .portal-note {
            margin-top: 16px;
            font-size: 13px;
            color: #5b6f65;
        }
        .portal-visual {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            min-height: 320px;
        }
        .portal-art {
            width: min(340px, 76vw);
            height: auto;
            display: block;
            filter: drop-shadow(0 20px 40px rgba(41, 69, 56, 0.14));
        }
        .portal-caption {
            position: absolute;
            right: 4%;
            bottom: 4%;
            padding: 14px 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            text-align: left;
        }
        .portal-caption strong {
            display: block;
            font-size: 13px;
            color: #1f3a2e;
        }
        .portal-caption small {
            display: block;
            font-size: 11px;
            color: #788b80;
            margin-top: 2px;
        }
    </style>
</head>
<body class="portal-page">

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
    <a href="login_user.php" class="top-login-btn">Login</a>
</header>

<main class="portal-main">
    <section class="pre-login-banner welcome-banner">
        <div class="portal-copy">
            <span class="portal-eyebrow banner-text-anim">Your Space to Reset &amp; Recharge</span>
            <h1 class="portal-hero-title banner-text-anim banner-text-delay-1">
                Take a Moment,<br>
                <span class="balance-slide-out">Find Your Balance.</span>
            </h1>
            <p class="portal-hero-desc banner-text-anim banner-text-delay-2">
                Luangkan waktu sejenak untuk bernapas, fokus, dan membangun kebiasaan digital yang lebih sehat bersama CalmSpace.
            </p>
            <div class="portal-actions banner-text-anim banner-text-delay-3">
                <a href="login_user.php" class="portal-cta">Mulai Jelajahi &rarr;</a>
            </div>
            <div class="portal-note banner-text-anim banner-text-delay-4">
                &#10022; Small steps, better wellbeing.
            </div>
        </div>

        <div class="portal-visual">
            <svg class="portal-art" viewBox="0 0 340 340" aria-hidden="true">
                <defs>
                    <radialGradient id="orbGrad" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#ffe2a3"/>
                        <stop offset="65%" stop-color="#f3bc76"/>
                        <stop offset="100%" stop-color="#e59f59"/>
                    </radialGradient>
                </defs>
                <ellipse cx="170" cy="170" rx="135" ry="72" transform="rotate(-24 170 170)" fill="none" stroke="rgba(57, 123, 104, 0.24)" stroke-width="1.5"/>
                <circle cx="170" cy="170" r="96" fill="url(#orbGrad)"/>
                <path d="M214 96 C252 84, 286 106, 294 142 C258 152, 224 132, 214 96 Z" fill="#5a9b82"/>
                <path d="M92 214 C124 218, 146 242, 148 274 C116 270, 94 246, 92 214 Z" fill="#7ab39b"/>
            </svg>
            <div class="portal-caption caption-floating">
                <strong>Breathe in.</strong>
                <small>Let the moment slow down.</small>
            </div>
        </div>
    </section>
</main>

</body>
</html>