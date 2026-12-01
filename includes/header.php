<?php
require_once __DIR__ . '/fungsi.php';
$menu = ['index' => '🏠 Mulai', 'wudu' => '💧 Wudu', 'salat' => '🕌 Salat', 'dzikir' => '📿 Dzikir',
         'juzamma' => '📖 Juz Amma', 'kuis' => '⭐ Kuis', 'sumber' => '📚 Sumber'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul) ?> | Teman Ibadah</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrap">
<h1>🌙 Teman Ibadah</h1>
<p class="sub">Belajar salat, dzikir, dan Juz Amma sambil bermain.</p>
<nav>
<?php foreach ($menu as $k => $l): ?>
  <a href="<?= $k ?>.php"<?= $k === $aktif ? ' aria-current="page"' : '' ?>><?= $l ?></a>
<?php endforeach; ?>
</nav>
<main>
