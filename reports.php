<?php
require 'config/koneksi.php';
$pageTitle = 'Laporan SDG 3';
$focus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(duration_minutes),0) total FROM focus_sessions WHERE session_type='focus'"))['total'];
$moods = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM mood_entries"))['total'];
$breaks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM eye_breaks"))['total'];
$avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ROUND(AVG(stress_level),1) avg_stress FROM mood_entries"))['avg_stress'];
$recent = mysqli_query($conn, "SELECT session_type,duration_minutes,created_at FROM focus_sessions ORDER BY created_at DESC LIMIT 10");
require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">SDG 3 · GOOD HEALTH AND WELL-BEING</span><h1>Laporan Keseimbangan Digital</h1><p>Pantau kebiasaan fokus, jurnal suasana hati, dan jeda istirahatmu.</p></section>
<section class="stats-grid report-stats">
 <article class="stat-card"><span>Total Waktu Fokus</span><strong><?= (int)$focus ?>m</strong><small>Akumulasi sesi fokus</small></article>
 <article class="stat-card"><span>Jurnal Tersimpan</span><strong><?= (int)$moods ?></strong><small>Catatan suasana hati</small></article>
 <article class="stat-card"><span>Istirahat Mata</span><strong><?= (int)$breaks ?></strong><small>Jeda 20-20-20 tercatat</small></article>
 <article class="stat-card"><span>Rata-rata Tingkat Stres</span><strong><?= $avg===null?'—':htmlspecialchars($avg) ?><em>/10</em></strong><small>Berdasarkan jurnal yang diisi</small></article>
</section>
<section class="panel mt-4"><h2>Aktivitas Fokus Terbaru</h2>
<?php if(mysqli_num_rows($recent)===0): ?><p class="muted">Belum ada sesi yang tercatat. Mulai sesi fokus dari halaman utama.</p><?php else: ?>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Jenis Sesi</th><th>Durasi</th><th>Waktu</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($recent)): ?><tr><td><?= htmlspecialchars(ucfirst($r['session_type'])) ?></td><td><?= (int)$r['duration_minutes'] ?> menit</td><td><?= date('d M Y H:i',strtotime($r['created_at'])) ?></td></tr><?php endwhile; ?>
</tbody></table></div><?php endif; ?></section>
<?php require 'includes/footer.php'; ?>
