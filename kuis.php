<?php $judul = 'Kuis'; $aktif = 'kuis'; require 'includes/header.php';
$Q = $K['kuis']; $kirim = ($_SERVER['REQUEST_METHOD'] === 'POST'); $skor = 0;
if ($kirim) foreach ($Q as $i => $q) { if (isset($_POST['j'][$i]) && (int)$_POST['j'][$i] === $q[2]) $skor++; } ?>
<div class="card"><h2>⭐ Kuis seru</h2>
<?php if ($kirim): ?><div class="why"><b>Skor: <?= $skor ?> dari <?= count($Q) ?></b> <?= $skor >= 6 ? 'Masyaallah, hebat sekali!' : 'Bagus! Baca lagi panduannya lalu coba lagi.' ?></div><?php endif; ?>
<form method="post" action="kuis.php">
<?php foreach ($Q as $i => $q): $pilih = $_POST['j'][$i] ?? null; ?>
  <h3><?= $i + 1 ?>. <?= h($q[0]) ?></h3>
  <?php foreach ($q[1] as $k => $o): $cls = ''; if ($kirim) { if ($k === $q[2]) $cls = ' ok'; elseif ($pilih !== null && (int)$pilih === $k) $cls = ' no'; } ?>
    <label class="opt<?= $cls ?>"><input type="radio" name="j[<?= $i ?>]" value="<?= $k ?>"<?= ($pilih !== null && (int)$pilih === $k) ? ' checked' : '' ?> required> <?= h($o) ?></label>
  <?php endforeach; ?>
  <?php if ($kirim): ?><p class="note"><?= ($pilih !== null && (int)$pilih === $q[2]) ? '✅ Benar. ' : '💡 Belum tepat. ' ?><?= h($q[3]) ?></p><?php endif; ?>
<?php endforeach; ?>
<div class="row" style="margin-top:12px"><button class="btn" type="submit">Periksa jawaban</button><a class="btn ghost" href="kuis.php">Ulangi</a></div>
</form></div>
<?php require 'includes/footer.php'; ?>
