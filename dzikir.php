<?php $judul = 'Dzikir'; $aktif = 'dzikir'; require 'includes/header.php'; ?>
<div class="card"><h2>Dzikir setelah salat</h2>
<?php kenapa('Dzikir membuat hati tenang dan mengingatkan kita bahwa Allah selalu dekat.',
 'QS. Ar-Ra’d: 28, hati menjadi tenteram dengan mengingat Allah. HR. Muslim: setelah salat, bertasbih, bertahmid, dan bertakbir masing-masing 33 kali.'); ?>
<p>Awali dengan istigfar “Astaghfirullah” 3 kali, lalu mulai menghitung.</p></div>
<div class="card" id="dz" style="text-align:center"></div>
<script>
const D = <?= json_encode($K['dzikir'], JSON_UNESCAPED_UNICODE) ?>;
let c = 0, i = 0;
function gambar() {
  const el = document.getElementById('dz');
  if (i >= D.length) { el.innerHTML = '<div class="big">🎉</div><h3>Barakallahu fiik! Dzikirmu selesai.</h3><button class="btn alt" onclick="c=0;i=0;gambar()">Ulangi</button>'; return; }
  el.innerHTML = '<div class="ar" style="text-align:center">' + D[i][0] + '</div><p><b>' + D[i][1] + '</b><br><span class="sub">' + D[i][2] + '</span></p>' +
    '<button class="tasbih" onclick="tap()" aria-label="Hitung dzikir">' + c + '</button><p class="sub">dari 33. Ketuk tombol bulat.</p>';
}
function tap() { c++; if (c === 33) { c = 0; i++; } gambar(); }
gambar();
</script>
<?php require 'includes/footer.php'; ?>
