<?php
$judulHalaman = 'Kuis Seru Ibadah Anak — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();
$bankSoal = $data['kuis'] ?? [];
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('kuis', 'page-hero-icon') ?>
            <div>
                <h1>Kuis Tantangan Ibadah</h1>
                <p>Jawab <strong>10 soal acak</strong> dari bank <?= count($bankSoal) ?> pertanyaan seputar Wudu, Salat, Dzikir, dan Surat Pendek Pilihan!</p>
            </div>
        </div>
        <button type="button" class="btn-bouncy btn-primary" onclick="mulaiKuisBaru()">Acak Soal Baru</button>
    </div>

    <div class="quiz-tabs" role="tablist" aria-label="Mode Permainan Kuis">
        <button type="button" class="quiz-tab-btn active" id="tabBtnPilgan" onclick="gantiModeKuis('pilgan')">
            Kuis Pilihan Ganda
        </button>
        <button type="button" class="quiz-tab-btn" id="tabBtnUrutan" onclick="gantiModeKuis('urutan')">
            Tantangan Susun Urutan
        </button>
    </div>

    <div class="quiz-container" id="panelPilgan">
        <div class="quiz-card" id="quizStage">
            <!-- Konten kuis dirender dinamis oleh JavaScript -->
        </div>
    </div>

    <div class="quiz-container" id="panelUrutan" style="display: none;">
        <div class="quiz-card" id="orderingStage">
            <!-- Konten mini-game susun urutan dirender dinamis oleh JavaScript -->
        </div>
    </div>
</div>

<script>
    const BANK_SOAL = <?= json_encode($bankSoal, JSON_UNESCAPED_UNICODE) ?>;
    const JUMLAH_SOAL_PER_SESI = 10;

    let soalSesiIni = [];
    let indeksSoal = 0;
    let skorBenar = 0;
    let sudahMenjawab = false;

    // Algoritma Fisher-Yates Shuffle untuk mengacak soal & pilihan jawaban
    function acakArray(array) {
        const salinan = [...array];
        for (let i = salinan.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [salinan[i], salinan[j]] = [salinan[j], salinan[i]];
        }
        return salinan;
    }

    function mulaiKuisBaru() {
        const acakBank = acakArray(BANK_SOAL);
        soalSesiIni = acakBank.slice(0, Math.min(JUMLAH_SOAL_PER_SESI, acakBank.length)).map(item => ({
            ...item,
            pilihanAcak: acakArray(item.pilihan)
        }));
        indeksSoal = 0;
        skorBenar = 0;
        sudahMenjawab = false;
        renderSoalSekarang();
    }

    function renderSoalSekarang() {
        const stage = document.getElementById('quizStage');
        if (indeksSoal >= soalSesiIni.length) {
            renderHasilAkhir();
            return;
        }

        const soal = soalSesiIni[indeksSoal];
        const nomor = indeksSoal + 1;
        const total = soalSesiIni.length;
        const persen = Math.round((nomor / total) * 100);
        const hurufOpsi = ['A', 'B', 'C', 'D'];

        let opsiHtml = '';
        soal.pilihanAcak.forEach((teksOpsi, idx) => {
            opsiHtml += `
                <button type="button" class="quiz-option-btn" onclick="pilihJawaban(this, ${idx})">
                    <span class="step-number" style="width:32px;height:32px;font-size:0.95rem;">${hurufOpsi[idx]}</span>
                    <span>${teksOpsi}</span>
                </button>
            `;
        });

        stage.innerHTML = `
            <div class="quiz-top-bar">
                <span class="quiz-cat-badge">Kategori: ${soal.kategori}</span>
                <strong>Soal ${nomor} dari ${total}</strong>
            </div>
            <div class="progress-track">
                <div class="progress-fill" style="width: ${persen}%;"></div>
            </div>
            <h2 class="quiz-question-text">${soal.pertanyaan}</h2>
            <div class="quiz-options-grid">${opsiHtml}</div>
            <div class="quiz-feedback" id="quizFeedback"></div>
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-bouncy btn-sky" id="btnNextSoal" style="display:none;" onclick="soalBerikutnya()">
                    ${nomor === total ? 'Lihat Nilai Akhir' : 'Soal Berikutnya →'}
                </button>
            </div>
        `;
    }

    function pilihJawaban(btnElement, indeksPilihan) {
        if (sudahMenjawab) return;
        sudahMenjawab = true;

        const soal = soalSesiIni[indeksSoal];
        const jawabanUser = soal.pilihanAcak[indeksPilihan];
        const benar = jawabanUser === soal.jawaban;

        const semuaBtn = document.querySelectorAll('.quiz-option-btn');
        semuaBtn.forEach((btn, idx) => {
            btn.disabled = true;
            if (soal.pilihanAcak[idx] === soal.jawaban) {
                btn.classList.add('correct');
            }
        });

        const feedbackEl = document.getElementById('quizFeedback');
        if (benar) {
            skorBenar++;
            btnElement.classList.add('correct');
            feedbackEl.style.background = 'var(--emerald-soft)';
            feedbackEl.style.borderColor = 'var(--emerald)';
            feedbackEl.innerHTML = `MasyaAllah, Jawaban Benar!<br><small style="font-weight:600;">${soal.penjelasan}</small>`;
        } else {
            btnElement.classList.add('wrong');
            feedbackEl.style.background = '#FEE2E2';
            feedbackEl.style.borderColor = '#EF4444';
            feedbackEl.innerHTML = `Belum Tepat. Jawaban yang benar: <strong>${soal.jawaban}</strong><br><small style="font-weight:600;">${soal.penjelasan}</small>`;
        }

        feedbackEl.style.display = 'block';
        document.getElementById('btnNextSoal').style.display = 'inline-flex';
    }

    function soalBerikutnya() {
        indeksSoal++;
        sudahMenjawab = false;
        renderSoalSekarang();
    }

    function renderHasilAkhir() {
        const nilai = Math.round((skorBenar / soalSesiIni.length) * 100);
        const data = getProgressData();
        if (nilai > data.quizHighScore) {
            data.quizHighScore = nilai;
            saveProgressData(data);
        }

        let predikat = 'Terus Semangat Belajar!';
        if (nilai === 100) predikat = 'Sempurna! Kamu Juara Ibadah!';
        else if (nilai >= 80) predikat = 'Luar Biasa! Pengetahuan Ibadahmu Hebat!';
        else if (nilai >= 60) predikat = 'Bagus Sekali! Yuk Coba Lagi Biar Makin Mahir!';

        document.getElementById('quizStage').innerHTML = `
            <div class="quiz-result-box">
                <div class="score-circle">${nilai}</div>
                <h2>${predikat}</h2>
                <p style="font-size: 1.05rem; color: var(--text-muted); margin: 8px 0 22px;">
                    Kamu menjawab benar <strong>${skorBenar}</strong> dari <strong>${soalSesiIni.length}</strong> pertanyaan acak.
                </p>
                <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                    <button type="button" class="btn-bouncy btn-primary" onclick="mulaiKuisBaru()">Main Lagi (Acak Soal Baru)</button>
                    <a href="index.php" class="btn-bouncy btn-outline">Kembali ke Beranda</a>
                </div>
            </div>
        `;
    }

    // ================= MINI-GAME SUSUN URUTAN =================
    const PAKET_URUTAN = [
        {
            judul: 'Urutan Tata Cara Wudu (Bagian Awal)',
            kategori: 'Wudu',
            langkah: [
                'Niat & Membasuh Telapak Tangan',
                'Berkumur-kumur',
                'Membasuh Lubang Hidung',
                'Membasuh Seluruh Muka',
                'Membasuh Kedua Tangan sampai Siku'
            ]
        },
        {
            judul: 'Urutan Tata Cara Wudu (Bagian Akhir)',
            kategori: 'Wudu',
            langkah: [
                'Membasuh Seluruh Muka',
                'Membasuh Kedua Tangan sampai Siku',
                'Mengusap Sebagian Kepala',
                'Mengusap Kedua Telinga',
                'Membasuh Kedua Kaki hingga Mata Kaki'
            ]
        },
        {
            judul: 'Urutan Gerakan Salat (Awal hingga Sujud)',
            kategori: 'Salat',
            langkah: [
                'Niat & Takbiratul Ihram',
                'Membaca Al-Fatihah & Surat Pendek',
                'Rukuk dengan Tuma\'ninah',
                'I\'tidal (Bangkit dari Rukuk)',
                'Sujud Pertama'
            ]
        },
        {
            judul: 'Urutan Gerakan Salat (Rakaat Akhir)',
            kategori: 'Salat',
            langkah: [
                'Rukuk dengan Tuma\'ninah',
                'I\'tidal (Bangkit dari Rukuk)',
                'Sujud',
                'Duduk di Antara Dua Sujud',
                'Tasyahud Akhir & Salam'
            ]
        }
    ];

    let indeksPaketUrutan = 0;
    let kartuUrutanSaatIni = [];
    let statusPeriksaUrutan = false;
    let indeksKartuDipilih = null;

    function gantiModeKuis(mode) {
        const panelPilgan = document.getElementById('panelPilgan');
        const panelUrutan = document.getElementById('panelUrutan');
        const btnPilgan = document.getElementById('tabBtnPilgan');
        const btnUrutan = document.getElementById('tabBtnUrutan');

        if (mode === 'urutan') {
            panelPilgan.style.display = 'none';
            panelUrutan.style.display = 'block';
            btnPilgan.classList.remove('active');
            btnUrutan.classList.add('active');
            if (kartuUrutanSaatIni.length === 0) {
                mulaiGameUrutan();
            }
        } else {
            panelUrutan.style.display = 'none';
            panelPilgan.style.display = 'block';
            btnUrutan.classList.remove('active');
            btnPilgan.classList.add('active');
        }
    }

    function mulaiGameUrutan(berikutnya = false) {
        if (berikutnya) {
            indeksPaketUrutan = (indeksPaketUrutan + 1) % PAKET_URUTAN.length;
        } else {
            indeksPaketUrutan = Math.floor(Math.random() * PAKET_URUTAN.length);
        }

        const paket = PAKET_URUTAN[indeksPaketUrutan];
        let acak = acakArray(paket.langkah);
        // Pastikan tidak langsung terurut sempurna saat mulai
        if (acak.every((val, idx) => val === paket.langkah[idx])) {
            [acak[0], acak[1]] = [acak[1], acak[0]];
        }

        kartuUrutanSaatIni = acak;
        statusPeriksaUrutan = false;
        indeksKartuDipilih = null;
        renderGameUrutan();
    }

    function geserKartuUrutan(idx, arah) {
        if (statusPeriksaUrutan) return;
        const target = idx + arah;
        if (target < 0 || target >= kartuUrutanSaatIni.length) return;
        [kartuUrutanSaatIni[idx], kartuUrutanSaatIni[target]] = [kartuUrutanSaatIni[target], kartuUrutanSaatIni[idx]];
        indeksKartuDipilih = null;
        renderGameUrutan();
    }

    function klikKartuUrutan(idx) {
        if (statusPeriksaUrutan) return;
        if (indeksKartuDipilih === null) {
            indeksKartuDipilih = idx;
        } else if (indeksKartuDipilih === idx) {
            indeksKartuDipilih = null;
        } else {
            [kartuUrutanSaatIni[indeksKartuDipilih], kartuUrutanSaatIni[idx]] = [kartuUrutanSaatIni[idx], kartuUrutanSaatIni[indeksKartuDipilih]];
            indeksKartuDipilih = null;
        }
        renderGameUrutan();
    }

    function periksaUrutan() {
        statusPeriksaUrutan = true;
        indeksKartuDipilih = null;
        renderGameUrutan();
    }

    function renderGameUrutan() {
        const stage = document.getElementById('orderingStage');
        const paket = PAKET_URUTAN[indeksPaketUrutan];
        let jumlahBenar = 0;

        let kartuHtml = '';
        kartuUrutanSaatIni.forEach((teks, idx) => {
            const benar = teks === paket.langkah[idx];
            if (statusPeriksaUrutan && benar) jumlahBenar++;

            let statusClass = '';
            if (statusPeriksaUrutan) {
                statusClass = benar ? 'order-correct' : 'order-wrong';
            } else if (indeksKartuDipilih === idx) {
                statusClass = 'order-selected';
            }

            kartuHtml += `
                <div class="order-card ${statusClass}" onclick="klikKartuUrutan(${idx})">
                    <div class="order-card-left">
                        <span class="step-number">${idx + 1}</span>
                        <span class="order-card-text">${teks}</span>
                    </div>
                    <div class="order-card-actions" onclick="event.stopPropagation()">
                        <button type="button" class="order-move-btn" onclick="geserKartuUrutan(${idx}, -1)" ${idx === 0 || statusPeriksaUrutan ? 'disabled' : ''} aria-label="Naik">&uarr;</button>
                        <button type="button" class="order-move-btn" onclick="geserKartuUrutan(${idx}, 1)" ${idx === kartuUrutanSaatIni.length - 1 || statusPeriksaUrutan ? 'disabled' : ''} aria-label="Turun">&darr;</button>
                    </div>
                </div>
            `;
        });

        let feedbackHtml = '';
        if (statusPeriksaUrutan) {
            const semuaBenar = jumlahBenar === paket.langkah.length;
            feedbackHtml = `
                <div class="quiz-feedback" style="display:block; background:${semuaBenar ? 'var(--emerald-soft)' : '#FEF3C7'}; border-color:${semuaBenar ? 'var(--emerald)' : 'var(--amber-dark)'};">
                    ${semuaBenar
                        ? 'MasyaAllah, Hebat! Semua urutan gerakan sudah benar!'
                        : `Kamu berhasil menyusun <strong>${jumlahBenar} dari ${paket.langkah.length}</strong> langkah dengan tepat. Yuk coba lagi atau lanjut ke soal berikutnya!`}
                </div>
            `;
        }

        stage.innerHTML = `
            <div class="quiz-top-bar">
                <span class="quiz-cat-badge">Kategori: ${paket.kategori}</span>
                <strong>Susun dari Langkah 1 sampai 5</strong>
            </div>
            <h2 class="quiz-question-text" style="margin-bottom: 6px;">${paket.judul}</h2>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 18px;">
                Klik dua kartu untuk menukar posisinya, atau gunakan tombol <strong>&uarr; / &darr;</strong> di sebelah kanan kartu.
            </p>
            <div class="order-list">${kartuHtml}</div>
            ${feedbackHtml}
            <div style="margin-top: 20px; display: flex; gap: 12px; justify-content: flex-end; flex-wrap: wrap;">
                ${!statusPeriksaUrutan
                    ? `<button type="button" class="btn-bouncy btn-primary" onclick="periksaUrutan()">Periksa Urutan</button>`
                    : `<button type="button" class="btn-bouncy btn-outline" onclick="mulaiGameUrutan(false)">Acak Ulang</button>
                       <button type="button" class="btn-bouncy btn-primary" onclick="mulaiGameUrutan(true)">Main Lagi / Soal Berikutnya &rarr;</button>`
                }
            </div>
        `;
    }

    document.addEventListener('DOMContentLoaded', mulaiKuisBaru);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>