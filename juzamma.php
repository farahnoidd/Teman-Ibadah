<?php $judul = 'Juz Amma'; $aktif = 'juzamma'; require 'includes/header.php';
$s = max(0, min(count($K['surah']) - 1, (int)($_GET['s'] ?? 0)));
$sr = $K['surah'][$s]; ?>
<div class="card"><h2>Juz Amma: juz ke-30</h2>
<?php kenapa('Belajar dan mengajarkan Al-Qur’an adalah amalan yang dicintai Allah. Surat pendek mudah dihafal dan dipakai dalam salat.',
 'HR. Bukhari: “Sebaik-baik kalian adalah yang belajar Al-Qur’an dan mengajarkannya.”'); ?>
<div class="grid"><?php foreach ($K['surah'] as $k => $x): ?>
  <a class="tile" href="juzamma.php?s=<?= $k ?>" aria-pressed="<?= $k === $s ? 'true' : 'false' ?>"><b><?= h($x['n']) ?></b><br><span class="sub"><?= count($x['ay']) ?> ayat</span></a>
<?php endforeach; ?></div></div>
<div class="card">
  <h2><?= h($sr['n']) ?> (surat ke-<?= (int)$sr['no'] ?>)</h2>
  <p class="sub">Artinya: <?= h($sr['arti']) ?></p>
  <?php kenapa($sr['why'], $sr['dalil']); ?>
  <p class="note">Ketuk tiap ayat untuk melihat artinya.</p>
  <?php foreach ($sr['ay'] as $j => $a): ?>
    <details class="ayat"><summary><span class="ar"><?= h($a[0]) ?> ﴿<?= $j + 1 ?>﴾</span></summary><div class="t"><span class="lat"><?= h($a[2] ?? '') ?></span><br><?= h($a[1]) ?></div></details>
  <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
