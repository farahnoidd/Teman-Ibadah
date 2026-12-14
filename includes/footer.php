</main>

    <div id="starToast" class="star-toast" aria-live="polite"></div>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <?= renderIkon('logo', 'footer-logo') ?>
                <div>
                    <strong>Teman Ibadah — Platform Edukasi Ibadah Anak</strong>
                    <p>Belajar wudu, salat, dzikir, dan surat pendek pilihan jadi menyenangkan setiap hari.</p>
                </div>
            </div>
            <div class="footer-links">
                <a href="index.php">Beranda</a>
                <a href="wudu.php">Wudu</a>
                <a href="salat.php">Salat</a>
                <a href="dzikir.php">Dzikir</a>
                <a href="juzamma.php">Surat Pendek Pilihan</a>
                <a href="kuis.php">Kuis</a>
                <a href="sumber.php">Panduan & Sumber</a>
            </div>
        </div>
    </footer>

    <script>
        // Sistem Progres Belajar Anak (LocalStorage)
        const TI_STORAGE_KEY = 'teman_ibadah_progress_v2';

        function getProgressData() {
            const defaultData = {
                hafalSurat: [],
                wuduDone: false,
                salatDone: false,
                dzikirDone: false,
                quizHighScore: 0,
                orderingDone: false
            };
            try {
                const saved = JSON.parse(localStorage.getItem(TI_STORAGE_KEY));
                return saved ? { ...defaultData, ...saved } : defaultData;
            } catch (e) {
                return defaultData;
            }
        }

        function saveProgressData(data) {
            localStorage.setItem(TI_STORAGE_KEY, JSON.stringify(data));
        }

        function showStarToast(msg) {
            const toast = document.getElementById('starToast');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('show');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2600);
        }

        // Toggle Menu Mobile
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('navToggle');
            const menu = document.getElementById('navMenu');
            if (toggle && menu) {
                toggle.addEventListener('click', () => {
                    menu.classList.toggle('open');
                });
            }
        });
    </script>
</body>
</html>