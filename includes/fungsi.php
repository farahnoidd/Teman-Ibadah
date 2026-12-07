<?php
// Fungsi bantu dan data konten (dibaca dari data/konten.json)
$K = json_decode(file_get_contents(__DIR__ . '/../data/konten.json'), true);
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function kenapa($teks, $dalil){
  echo '<div class="why"><b>Kenapa?</b> ' . h($teks) . '<div class="dalil">' . h($dalil) . '</div></div>';
}
function langkah($file, $list){
  $n = count($list);
  $i = max(1, min($n, (int)($_GET['l'] ?? 1)));
  list($e, $t, $x) = $list[$i - 1];
  echo '<div class="card"><div class="bar"><i style="width:' . round($i / $n * 100) . '%"></i></div>';
  echo '<div class="big">' . $e . '</div><h3>Langkah ' . $i . ' dari ' . $n . ': ' . h($t) . '</h3><p>' . h($x) . '</p>';
  foreach (($list[$i - 1][3] ?? []) as $b) echo '<div class="ar">' . h($b[0]) . '</div><p class="lat">' . h($b[1]) . '</p><p class="note">' . h($b[2]) . '</p>';
  echo '<div class="row">';
  if ($i > 1) echo '<a class="btn ghost" href="' . $file . '?l=' . ($i - 1) . '">Kembali</a>';
  if ($i < $n) echo '<a class="btn" href="' . $file . '?l=' . ($i + 1) . '">Lanjut</a>';
  else echo '<a class="btn alt" href="kuis.php">Coba kuis</a>';
  echo '</div></div>';
}
