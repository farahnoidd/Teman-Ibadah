<?php
$judulHalaman = 'Panduan & Sumber Materi — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('sumber', 'page-hero-icon') ?>
            <div>
                <h1>Tentang Platform & Sumber Materi</h1>
                <p>Referensi kurikulum ibadah anak dan konsep produk EdTech Teman Ibadah.</p>
            </div>
        </div>
    </div>

    <div class="steps-grid">
        <article class="step-card">
            <h3>Kurikulum Ibadah Anak</h3>
            <p>Materi tata cara wudu, gerakan salat, dan bacaan dzikir disusun berdasarkan tuntunan fikih ibadah dasar untuk anak usia 5–12 tahun dengan bahasa yang mudah dipahami.</p>
        </article>
        <article class="step-card">
            <h3>Teks & Terjemahan Al-Qur'an</h3>
            <p>Teks Arab dan terjemahan bahasa Indonesia pada 12 Surat Pendek Pilihan merujuk pada standar mushaf Kementerian Agama Republik Indonesia.</p>
        </article>
        <article class="step-card">
            <h3>Visi Produk EdTech</h3>
            <p>Membantu orang tua dan lembaga pendidikan (TK/TPA/SD) menghadirkan media belajar agama Islam yang interaktif, bebas iklan mengganggu, dan memotivasi anak lewat gamifikasi positif.</p>
        </article>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>