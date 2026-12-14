<?php
$judulHalaman = 'Belajar Tata Cara Wudu — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();
$langkahWudu = $data['wudu'] ?? [];
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('wudu', 'page-hero-icon') ?>
            <div>
                <h1>Tata Cara Berwudu</h1>
                <p>Ikuti 9 urutan wudu yang benar dengan gambar ilustrasi gerakan dan bacaan doanya.</p>
            </div>
        </div>
        <button type="button" class="btn-bouncy btn-sky" id="btnSelesaiWudu" onclick="tandaiSelesaiWudu()">
            Selesai Belajar Wudu ✓
        </button>
    </div>

    <div class="steps-grid">
        <?php foreach ($langkahWudu as $item): ?>
            <article class="step-card">
                <div class="step-card-header">
                    <div class="step-number"><?= (int)$item['langkah'] ?></div>
                    <h3><?= e($item['judul']) ?></h3>
                </div>

                <?= renderIlustrasiLangkah('wudu', (int)$item['langkah'], $item['gambar'] ?? '') ?>

                <?php if (!empty($item['arab'])): ?>
                    <div class="doa-box">
                        <p class="arabic-text"><?= e($item['arab']) ?></p>
                        <p class="doa-latin"><?= e($item['latin']) ?></p>
                        <p class="doa-arti">"<?= e($item['arti']) ?>"</p>
                    </div>
                <?php endif; ?>

                <p class="step-desc"><?= e($item['penjelasan']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function tandaiSelesaiWudu() {
        const data = getProgressData();
        if (!data.wuduDone) {
            data.wuduDone = true;
            saveProgressData(data);
            showStarToast('Lencana Ahli Wudu Terbuka!');
        } else {
            showStarToast('Kamu sudah menyelesaikan modul Wudu!');
        }
        cekStatusWudu();
    }

    function cekStatusWudu() {
        const data = getProgressData();
        const btn = document.getElementById('btnSelesaiWudu');
        if (data.wuduDone && btn) {
            btn.textContent = 'Sudah Dipelajari ✓';
            btn.classList.remove('btn-sky');
            btn.classList.add('btn-emerald');
        }
    }

    document.addEventListener('DOMContentLoaded', cekStatusWudu);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>