<?php
require_once __DIR__ . '/fungsi.php';
$halamanAktif = basename($_SERVER['PHP_SELF']);
$judulHalaman = $judulHalaman ?? 'Teman Ibadah — Belajar Ibadah Seru untuk Anak';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?></title>
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Fredoka:wght@500;600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar-wrapper">
        <div class="container navbar-inner">
            <a href="index.php" class="brand-logo">
                <?= renderIkon('logo', 'brand-icon') ?>
                <div class="brand-text">
                    <span class="brand-title">Teman Ibadah</span>
                    <span class="brand-tagline">Kids Islamic EdTech</span>
                </div>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="index.php" class="nav-item <?= $halamanAktif === 'index.php' ? 'active' : '' ?>">
                    <?= renderIkon('home', 'nav-svg') ?>
                    <span>Beranda</span>
                </a>
                <a href="wudu.php" class="nav-item <?= $halamanAktif === 'wudu.php' ? 'active' : '' ?>">
                    <?= renderIkon('wudu', 'nav-svg') ?>
                    <span>Wudu</span>
                </a>
                <a href="salat.php" class="nav-item <?= $halamanAktif === 'salat.php' ? 'active' : '' ?>">
                    <?= renderIkon('salat', 'nav-svg') ?>
                    <span>Salat</span>
                </a>
                <a href="dzikir.php" class="nav-item <?= $halamanAktif === 'dzikir.php' ? 'active' : '' ?>">
                    <?= renderIkon('dzikir', 'nav-svg') ?>
                    <span>Dzikir</span>
                </a>
                <a href="juzamma.php" class="nav-item <?= $halamanAktif === 'juzamma.php' ? 'active' : '' ?>">
                    <?= renderIkon('quran', 'nav-svg') ?>
                    <span>Surat Pendek Pilihan</span>
                </a>
                <a href="kuis.php" class="nav-item nav-item-quiz <?= $halamanAktif === 'kuis.php' ? 'active' : '' ?>">
                    <?= renderIkon('kuis', 'nav-svg') ?>
                    <span>Kuis Seru</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="main-content">
