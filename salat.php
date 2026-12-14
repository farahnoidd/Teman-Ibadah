<?php
$judulHalaman = 'Belajar Tata Cara Salat — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();
$langkahSalat = $data['salat'] ?? [];
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('salat', 'page-hero-icon') ?>
            <div>
                <h1>Panduan Gerakan & Bacaan Salat</h1>
                <p>Pelajari 10 langkah gerakan salat secara tertib dan tuma'ninah lengkap dengan ilustrasinya.</p>
            </div>
        </div>
        <button type="button" class="btn-bouncy btn-emerald" id="btnSelesaiSalat" onclick="tandaiSelesaiSalat()">
            Selesai Belajar Salat ✓
        </button>
    </div>

    <div class="steps-grid">
        <?php foreach ($langkahSalat as $item): ?>
            <article class="step-card">
                <div class="step-card-header">
                    <div class="step-number salat-num"><?= (int)$item['langkah'] ?></div>
                    <h3><?= e($item['judul']) ?></h3>
                </div>

                <?= renderIlustrasiLangkah('salat', (int)$item['langkah'], $item['gambar'] ?? '') ?>

                <?php if (!empty($item['arab'])): ?>
                    <div class="doa-box" style="border-left-color: var(--emerald);">
                        <p class="arabic-text"><?= e($item['arab']) ?></p>
                        <p class="doa-latin" style="color: var(--emerald-dark);"><?= e($item['latin']) ?></p>
                        <p class="doa-arti">"<?= e($item['arti']) ?>"</p>
                    </div>
                <?php endif; ?>

                <p class="step-desc"><?= e($item['penjelasan']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function tandaiSelesaiSalat() {
        const data = getProgressData();
        if (!data.salatDone) {
            data.salatDone = true;
            saveProgressData(data);
            showStarToast('Hebat! Kamu menyelesaikan materi Salat!');
        } else {
            showStarToast('Kamu sudah menyelesaikan modul Salat!');
        }
        cekStatusSalat();
    }

    function cekStatusSalat() {
        const data = getProgressData();
        const btn = document.getElementById('btnSelesaiSalat');
        if (data.salatDone && btn) {
            btn.textContent = 'Sudah Dipelajari ✓';
        }
    }

    document.addEventListener('DOMContentLoaded', cekStatusSalat);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>