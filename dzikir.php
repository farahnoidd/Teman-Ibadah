<?php
$judulHalaman = 'Dzikir Harian 3 Tasbih Interaktif — Teman Ibadah';
require_once __DIR__ . '/includes/header.php';

$data = ambilDataKonten();
$daftarDzikir = $data['dzikir'] ?? [];
?>

<div class="container">
    <div class="page-hero">
        <div class="page-hero-left">
            <?= renderIkon('dzikir', 'page-hero-icon') ?>
            <div>
                <h1>Dzikir Harian (3 Tasbih Digital)</h1>
                <p>Ketuk masing-masing lingkaran tasbih hingga mencapai target <strong>33 kali</strong> untuk melatih lisan berdzikir!</p>
            </div>
        </div>
        <button type="button" class="btn-bouncy btn-outline" onclick="resetSemuaTasbih()">Reset Semua</button>
    </div>

    <div class="dzikir-three-grid">
        <?php foreach ($daftarDzikir as $dz): ?>
            <?php
            $id = e($dz['id']);
            $warna = e($dz['warna']);
            $target = (int)$dz['target'];
            ?>
            <div class="tasbih-card tasbih-<?= $warna ?>" id="card-<?= $id ?>">
                <div>
                    <div class="tasbih-arabic"><?= e($dz['arab']) ?></div>
                    <h2 class="tasbih-latin"><?= e($dz['judul']) ?></h2>
                    <p class="tasbih-arti">"<?= e($dz['arti']) ?>"</p>
                </div>

                <button
                    type="button"
                    class="tasbih-ring-btn"
                    onclick="tambahDzikir('<?= $id ?>', <?= $target ?>)"
                    aria-label="Hitung <?= e($dz['judul']) ?>"
                >
                    <svg class="tasbih-ring-svg" viewBox="0 0 180 180">
                        <circle class="ring-bg" cx="90" cy="90" r="78"></circle>
                        <circle
                            class="ring-progress"
                            id="ring-<?= $id ?>"
                            cx="90"
                            cy="90"
                            r="78"
                            stroke-dasharray="490.08"
                            stroke-dashoffset="490.08"
                        ></circle>
                    </svg>
                    <div class="tasbih-inner-circle">
                        <span class="tasbih-count-num" id="count-<?= $id ?>">0</span>
                        <span class="tasbih-target-label">/ <?= $target ?>x</span>
                    </div>
                </button>

                <div class="tasbih-footer-actions">
                    <span class="status-done-pill">Selesai 33x ✓</span>
                    <button type="button" class="btn-reset-small" onclick="resetSatuTasbih('<?= $id ?>')">Ulangi</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    const CIRCUMFERENCE = 2 * Math.PI * 78; // 490.08
    const dzikirCounts = {
        subhanallah: 0,
        alhamdulillah: 0,
        allahuakbar: 0
    };
    let bonusDzikirClaimed = false;

    function updateTasbihUI(id, target = 33) {
        const count = dzikirCounts[id] || 0;
        const countEl = document.getElementById('count-' + id);
        const ringEl = document.getElementById('ring-' + id);
        const cardEl = document.getElementById('card-' + id);

        if (countEl) countEl.textContent = count;

        if (ringEl) {
            const progress = Math.min(count / target, 1);
            const offset = CIRCUMFERENCE * (1 - progress);
            ringEl.style.strokeDashoffset = offset.toFixed(2);
        }

        if (cardEl) {
            if (count >= target) {
                cardEl.classList.add('completed');
            } else {
                cardEl.classList.remove('completed');
            }
        }
    }

    function tambahDzikir(id, target) {
        if (dzikirCounts[id] < target) {
            dzikirCounts[id]++;
            updateTasbihUI(id, target);

            if (dzikirCounts[id] === target) {
                showStarToast(`Target 33x ${id.toUpperCase()} tercapai!`);
            }

            // Cek jika ketiga tasbih selesai 33x semua
            if (
                dzikirCounts.subhanallah >= 33 &&
                dzikirCounts.alhamdulillah >= 33 &&
                dzikirCounts.allahuakbar >= 33 &&
                !bonusDzikirClaimed
            ) {
                bonusDzikirClaimed = true;
                const data = getProgressData();
                data.dzikirDone = true;
                saveProgressData(data);
                showStarToast('Lencana Juara Tasbih 99x Terbuka!');
            }
        } else {
            showStarToast('Target 33x sudah tercapai! Tekan Ulangi jika ingin mengulang.');
        }
    }

    function resetSatuTasbih(id) {
        dzikirCounts[id] = 0;
        updateTasbihUI(id, 33);
    }

    function resetSemuaTasbih() {
        Object.keys(dzikirCounts).forEach(id => {
            dzikirCounts[id] = 0;
            updateTasbihUI(id, 33);
        });
        bonusDzikirClaimed = false;
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>