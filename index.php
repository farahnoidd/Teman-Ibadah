<?php $judul = 'Mulai'; $aktif = 'index'; require 'includes/header.php'; ?>
<div class="card">
  <div class="big">🕌📿📖</div>
  <h2>Ayo belajar bersama!</h2>
  <p>Pilih petualanganmu. Setiap bagian punya alasan, dalil, cara, dan permainan.</p>
  <div class="grid">
    <a class="tile" href="wudu.php"><b>💧 Wudu</b><br><?= count($K['wudu']) ?> langkah bersuci</a>
    <a class="tile" href="salat.php"><b>🕌 Salat</b><br><?= count($K['salat']) ?> langkah gerakan</a>
    <a class="tile" href="dzikir.php"><b>📿 Dzikir</b><br>Hitung 33 kali</a>
    <a class="tile" href="juzamma.php"><b>📖 Juz Amma</b><br><?= count($K['surah']) ?> surat pendek</a>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
