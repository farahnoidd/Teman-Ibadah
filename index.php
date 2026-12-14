<?php
$judulHalaman = 'Teman Ibadah — Dashboard Belajar Ibadah Anak';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();
$jumlahWudu = count($data['wudu'] ?? []);
$jumlahSalat = count($data['salat'] ?? []);
$jumlahSurat = count($data['surat_pendek'] ?? []);
$jumlahKuis = count($data['kuis'] ?? []);
?>

<div class="container">
    <!-- Hero & Gamification Grid -->
    <section class="hero-grid">
        <div class="hero-banner">
            <div>
                <span class="hero-badge">Platform Edukasi Islami Anak Usia 5–12 Tahun</span>
                <h1>Assalamu'alaikum, Sahabat Kecil!</h1>
                <p>Ayo belajar tata cara wudu, gerakan salat, dzikir harian, dan menghafal surat pendek pilihan dengan cara yang seru dan interaktif!</p>
                <div class="hero-actions">
                    <a href="wudu.php" class="btn-bouncy btn-primary">Mulai Petualangan Hari Ini!</a>
                    <a href="kuis.php" class="btn-bouncy btn-outline">Tantangan Kuis</a>
                </div>
            </div>
            <?= renderIkon('maskot', 'hero-mascot') ?>
        </div>

        <div class="gamification-card">
            <div>
                <div class="level-header">
                    <span class="level-badge">Progres Belajarmu</span>
                </div>
                <h3>Sahabat Rajin Ibadah</h3>
                <p style="font-size: 0.9rem; color: var(--text-muted);">Selesaikan setiap modul belajar dan kuis untuk membuka semua lencana pencapaianmu!</p>
            </div>

            <div>
                <strong style="font-size: 0.85rem; color: var(--text-muted);">Lencana Pencapaian Kamu:</strong>
                <div class="badges-row">
                    <div class="mini-badge" id="badgeWudu">Ahli Wudu</div>
                    <div class="mini-badge" id="badgeDzikir">Juara Tasbih</div>
                    <div class="mini-badge" id="badgeHafiz">Hafiz Cilik</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5 Kartu Modul Utama -->
    <section>
        <div class="section-header">
            <h2>Pilih Petualangan Belajarmu</h2>
            <span style="font-weight: 700; color: var(--emerald-dark);">5 Modul Interaktif Siap Dimainkan</span>
        </div>

        <div class="modules-grid">
            <a href="wudu.php" class="module-card card-sky">
                <div>
                    <div class="module-top">
                        <?= renderIkon('wudu', 'module-icon') ?>
                        <span class="module-pill"><?= $jumlahWudu ?> Langkah</span>
                    </div>
                    <h3>Belajar Wudu</h3>
                    <p>Panduan bersuci lengkap dengan gambar gerakan dan doa niat wudu.</p>
                </div>
                <span class="module-cta">Mulai Belajar &rarr;</span>
            </a>

            <a href="salat.php" class="module-card card-emerald">
                <div>
                    <div class="module-top">
                        <?= renderIkon('salat', 'module-icon') ?>
                        <span class="module-pill"><?= $jumlahSalat ?> Gerakan</span>
                    </div>
                    <h3>Tata Cara Salat</h3>
                    <p>Urutan gerakan salat dari takbiratul ihram hingga salam beserta bacaannya.</p>
                </div>
                <span class="module-cta" style="color: var(--emerald-dark);">Pelajari Salat &rarr;</span>
            </a>

            <a href="dzikir.php" class="module-card card-orange">
                <div>
                    <div class="module-top">
                        <?= renderIkon('dzikir', 'module-icon') ?>
                        <span class="module-pill">3 Tasbih 33x</span>
                    </div>
                    <h3>Dzikir Harian</h3>
                    <p>Tasbih digital interaktif Subhanallah, Alhamdulillah, dan Allahu Akbar.</p>
                </div>
                <span class="module-cta" style="color: var(--orange-dark);">Buka Tasbih &rarr;</span>
            </a>

            <a href="juzamma.php" class="module-card card-amber">
                <div>
                    <div class="module-top">
                        <?= renderIkon('quran', 'module-icon') ?>
                        <span class="module-pill"><?= $jumlahSurat ?> Surat</span>
                    </div>
                    <h3>Surat Pendek Pilihan</h3>
                    <p>Hafalan <?= $jumlahSurat ?> surat pendek pilihan Juz 30 lengkap dengan teks Arab, Latin, dan artinya.</p>
                </div>
                <span class="module-cta" style="color: var(--amber-dark);">Baca Surat &rarr;</span>
            </a>

            <a href="kuis.php" class="module-card card-purple">
                <div>
                    <div class="module-top">
                        <?= renderIkon('kuis', 'module-icon') ?>
                        <span class="module-pill"><?= $jumlahKuis ?> Bank Soal</span>
                    </div>
                    <h3>Kuis Seru Acak</h3>
                    <p>Uji pengetahuan ibadahmu dengan kuis pilihan ganda & tantangan susun urutan!</p>
                </div>
                <span class="module-cta" style="color: var(--purple);">Mainkan Kuis &rarr;</span>
            </a>
        </div>
    </section>

    <!-- Fakta Seru Islami -->
    <section class="bottom-dashboard-grid" style="grid-template-columns: 1fr;">
        <div class="fun-fact-card">
            <div>
                <span class="hero-badge" style="background: rgba(249, 115, 22, 0.15); color: #9A3412;">Tahukah Kamu?</span>
                <h3 id="funFactTitle">Keutamaan Menjaga Wudu</h3>
                <p id="funFactText">Anak yang berwudu sebelum tidur akan didoakan oleh malaikat sepanjang malam agar selalu dijaga dan diampuni oleh Allah SWT.</p>
            </div>
            <button type="button" class="btn-bouncy btn-primary" onclick="gantiFaktaSeru()">Fakta Seru Lainnya</button>
        </div>
    </section>
</div>

<script>
    const daftarFakta = [
        {
            judul: "Keutamaan Menjaga Wudu",
            teks: "Anak yang berwudu sebelum tidur akan didoakan oleh malaikat sepanjang malam agar selalu dijaga dan diampuni oleh Allah SWT."
        },
        {
            judul: "Pahala Membaca Satu Huruf Al-Qur'an",
            teks: "Setiap satu huruf Al-Qur'an yang kamu baca bernilai 10 kebaikan. Membaca Bismillah saja sudah ratusan pahala!"
        },
        {
            judul: "Senyum Itu Sedekah",
            teks: "Tersenyum ramah kepada orang tua, guru, dan teman-teman dicatat sebagai sedekah yang sangat disukai Rasulullah SAW."
        },
        {
            judul: "Kalimat yang Ringan di Lisan",
            teks: "Subhanallah wa bihamdihi adalah kalimat yang ringan diucapkan di lisan, namun sangat berat timbangan pahalanya di sisi Allah."
        }
    ];
    let indeksFakta = 0;

    function gantiFaktaSeru() {
        indeksFakta = (indeksFakta + 1) % daftarFakta.length;
        document.getElementById('funFactTitle').textContent = daftarFakta[indeksFakta].judul;
        document.getElementById('funFactText').textContent = daftarFakta[indeksFakta].teks;
    }

    function renderDashboardState() {
        const data = getProgressData();

        if (data.wuduDone) document.getElementById('badgeWudu').classList.add('unlocked');
        if (data.dzikirDone) document.getElementById('badgeDzikir').classList.add('unlocked');
        if (data.hafalSurat.length > 0) document.getElementById('badgeHafiz').classList.add('unlocked');
    }

    document.addEventListener('DOMContentLoaded', renderDashboardState);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>