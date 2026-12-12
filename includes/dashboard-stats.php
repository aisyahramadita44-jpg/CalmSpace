<!-- DASHBOARD STATISTIK -->
<section class="stats-grid dashboard-stats">

    <!-- TOTAL WAKTU FOKUS -->
    <article class="stat-card">
        <span>Total Waktu Fokus Hari Ini</span>
        <strong><?= $todayFocus ?>m</strong>
        <small>● Sesi kerja produktif</small>
        <b class="stat-icon">◴</b>
    </article>

    <!-- SCREEN TIME -->
    <article class="stat-card screen-stat">
        <span>Layar Hari Ini (Screen Time)</span>

        <strong>
            <?= $screenHours ?>j <?= $screenRemainder ?>m
            <em>/ 6j</em>
        </strong>

        <div class="progress screen-progress">
            <div class="progress-bar"
                style="width: <?= $screenProgress ?>%">
            </div>
        </div>

        <b class="stat-icon amber">▣</b>
    </article>

    <!-- SKOR KESEIMBANGAN DIGITAL -->
    <article class="stat-card score-stat">
        <span>Skor Keseimbangan Digital</span>

        <strong>
            <?= $wellnessScore ?><em>/100</em>
        </strong>

        <small>
            ✦ <?= htmlspecialchars($scoreLabel) ?>
        </small>

        <b class="stat-icon mint">♥</b>
    </article>

    <!-- RELAKSASI MATA -->
    <article class="stat-card">
        <span>Relaksasi Mata (20–20–20)</span>

        <strong>
            <?= $todayBreaks ?> <em>Kali</em>
        </strong>

        <small>＋ Istirahat mata tercatat</small>

        <b class="stat-icon blue">◉</b>
    </article>

</section>

<p class="screen-time-note">
    * Screen time menghitung waktu aktif saat tab CalmSpace
    terbuka dan terlihat.
</p>