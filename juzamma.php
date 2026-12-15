<?php
$judulHalaman = 'Surat Pendek Pilihan — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();         
$daftarSurat = $data['surat_pendek'] ?? [];
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('quran', 'page-hero-icon') ?>
            <div>
                <h1>Surat Pendek Pilihan</h1>
                <p>Pilih dan baca <strong><?= count($daftarSurat) ?> surat pendek pilihan</strong> lengkap dengan bacaan Arab, Latin, dan artinya.</p>
            </div>
        </div>
        <span class="module-pill" style="background: var(--amber-soft); color: #92400E; font-size: 0.95rem; padding: 8px 16px;" id="hafalCounterBadge">
            Hafal: 0 / <?= count($daftarSurat) ?> Surat
        </span>
    </div>

    <div class="surat-layout">
        <!-- Daftar 12 Surat -->
        <aside class="surat-sidebar">
            <input type="text" id="cariSuratInput" class="surat-search" placeholder="Cari nama surat..." onkeyup="filterDaftarSurat()">
            <div class="surat-list" id="suratListContainer">
                <?php foreach ($daftarSurat as $index => $surat): ?>
                    <button
                        type="button"
                        class="surat-tab-btn <?= $index === 0 ? 'active' : '' ?>"
                        data-index="<?= $index ?>"
                        data-nama="<?= strtolower(e($surat['nama'])) ?>"
                        onclick="pilihSurat(<?= $index ?>)"
                    >
                        <div>
                            <strong><?= ($index + 1) . '. ' . e($surat['nama']) ?></strong><br>
                            <small style="color: var(--text-muted);"><?= e($surat['arti_nama']) ?> • <?= (int)$surat['jumlah_ayat'] ?> Ayat</small>
                        </div>
                        <span class="hafal-mark" id="mark-<?= e($surat['id']) ?>"></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </aside>

        <!-- Detail Ayat Surat -->
        <section class="surat-detail-panel" id="suratDetailPanel">
            <!-- Diisi otomatis via JavaScript -->
        </section>
    </div>
</div>

<script>
    const DATA_SURAT = <?= json_encode($daftarSurat, JSON_UNESCAPED_UNICODE) ?>;
    let suratAktifIndex = 0;

    function pilihSurat(index) {
        suratAktifIndex = index;
        const surat = DATA_SURAT[index];
        if (!surat) return;

        document.querySelectorAll('.surat-tab-btn').forEach((btn, idx) => {
            btn.classList.toggle('active', idx === index);
        });

        const dataProg = getProgressData();
        const sudahHafal = dataProg.hafalSurat.includes(surat.id);

        let ayatHtml = '';
        surat.ayat.forEach(a => {
            ayatHtml += `
                <div class="ayat-card">
                    <div class="ayat-top">
                        <span class="ayat-num-badge">${a.nomor}</span>
                        <p class="arabic-text" style="flex:1;">${a.arab}</p>
                    </div>
                    <p class="ayat-latin">${a.latin}</p>
                    <p class="ayat-arti">${a.arti}</p>
                </div>
            `;
        });

        document.getElementById('suratDetailPanel').innerHTML = `
            <div class="surat-detail-header">
                <div>
                    <span class="module-pill" style="background: var(--emerald-soft); color: var(--emerald-dark);">${surat.kategori} • ${surat.jumlah_ayat} Ayat</span>
                    <h2 style="font-size: 1.8rem; margin-top: 6px;">Surat ${surat.nama}</h2>
                    <p style="color: var(--text-muted);">Arti: "${surat.arti_nama}"</p>
                </div>
                <button type="button" class="btn-bouncy ${sudahHafal ? 'btn-emerald' : 'btn-primary'}" onclick="tandaiHafalSurat('${surat.id}', '${surat.nama}')">
                    ${sudahHafal ? 'Sudah Hafal ✓' : 'Tandai Sudah Hafal'}
                </button>
            </div>
            <div>${ayatHtml}</div>
        `;
    }

    function tandaiHafalSurat(suratId, namaSurat) {
        const data = getProgressData();
        if (!data.hafalSurat.includes(suratId)) {
            data.hafalSurat.push(suratId);
            saveProgressData(data);
            showStarToast(`MasyaAllah! Hafal Surat ${namaSurat}!`);
        } else {
            showStarToast(`Surat ${namaSurat} sudah ada di daftar hafalanmu!`);
        }
        updateHafalUI();
        pilihSurat(suratAktifIndex);
    }

    function updateHafalUI() {
        const data = getProgressData();
        document.getElementById('hafalCounterBadge').textContent = `Hafal: ${data.hafalSurat.length} / ${DATA_SURAT.length} Surat`;

        DATA_SURAT.forEach(s => {
            const markEl = document.getElementById('mark-' + s.id);
            if (markEl) {
                markEl.textContent = data.hafalSurat.includes(s.id) ? '★' : '';
                markEl.style.color = '#F59E0B';
                markEl.style.fontSize = '1.2rem';
            }
        });
    }

    function filterDaftarSurat() {
        const keyword = document.getElementById('cariSuratInput').value.toLowerCase().trim();
        document.querySelectorAll('.surat-tab-btn').forEach(btn => {
            const nama = btn.getAttribute('data-nama');
            btn.style.display = nama.includes(keyword) ? 'flex' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateHafalUI();
        pilihSurat(0);
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
