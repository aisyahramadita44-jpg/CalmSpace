<?php
require 'config/koneksi.php';
$pageTitle = 'Mood & Stress Journal';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $mood = trim($_POST['mood'] ?? '');
  $stress = (int)($_POST['stress_level'] ?? 1);
  $note = trim($_POST['note'] ?? '');
  if ($mood !== '' && $stress >= 1 && $stress <= 10) {
    $stmt = mysqli_prepare($conn, "INSERT INTO mood_entries (mood, stress_level, note) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sis", $mood, $stress, $note);
    mysqli_stmt_execute($stmt);
    header("Location: journal.php?saved=1"); exit;
  }
}
$entries = mysqli_query($conn, "SELECT * FROM mood_entries ORDER BY created_at DESC LIMIT 20");
require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">KENALI DIRIMU</span><h1>Mood &amp; Stress Journal</h1><p>Luangkan waktu untuk mengenali suasana hati dan mencatat hal yang sedang kamu rasakan.</p></section>
<div class="content-grid">
  <section class="panel form-panel">
    <h2>Bagaimana perasaanmu hari ini?</h2>
    <?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Catatan berhasil disimpan.</div><?php endif; ?>
    <form method="post">
      <label class="form-label">Pilih suasana hati</label>
      <div class="mood-options">
        <?php foreach(['Senang'=>'😊','Tenang'=>'😌','Biasa saja'=>'🙂','Lelah'=>'😴','Sedih'=>'😔','Cemas'=>'😟'] as $name=>$emoji): ?>
        <label class="mood-choice"><input type="radio" name="mood" value="<?= $name ?>" required><span><?= $emoji ?><small><?= $name ?></small></span></label>
        <?php endforeach; ?>
      </div>
      <label class="form-label mt-4" for="stress">Tingkat stres: <b id="stressValue">3</b>/10</label>
      <input class="form-range" type="range" min="1" max="10" value="3" name="stress_level" id="stress">
      <label class="form-label mt-3" for="note">Ceritakan harimu (opsional)</label>
      <textarea class="form-control" name="note" id="note" rows="4" placeholder="Apa yang ingin kamu catat hari ini?"></textarea>
      <button class="btn-primary-custom mt-3" type="submit">Simpan Jurnal</button>
    </form>
  </section>
  <section class="panel">
    <h2>Riwayat Jurnal</h2>
    <?php if(mysqli_num_rows($entries)===0): ?><p class="muted">Belum ada catatan. Jurnal pertamamu akan muncul di sini.</p><?php endif; ?>
    <?php while($row=mysqli_fetch_assoc($entries)): ?>
      <article class="journal-entry"><div><b><?= htmlspecialchars($row['mood']) ?></b><span class="stress-chip">Stres <?= (int)$row['stress_level'] ?>/10</span></div><p><?= nl2br(htmlspecialchars($row['note'] ?: 'Tidak ada catatan tambahan.')) ?></p><small><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></small></article>
    <?php endwhile; ?>
  </section>
</div>
<?php require 'includes/footer.php'; ?>
