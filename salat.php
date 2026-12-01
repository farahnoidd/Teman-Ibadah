<?php $judul = 'Salat'; $aktif = 'salat'; require 'includes/header.php'; ?>
<div class="card"><h2>Salat: mengingat Allah</h2>
<?php kenapa('Salat adalah cara kita berterima kasih dan dekat dengan Allah. Salat juga melatih disiplin dan ketenangan.',
 'QS. Thaha: 14, “Dirikanlah salat untuk mengingat Aku.” QS. Al-‘Ankabut: 45, salat mencegah perbuatan keji dan mungkar. Hadis (HR. Bukhari): “Salatlah sebagaimana kalian melihat aku salat.”'); ?>
<h3>Jumlah rakaat</h3>
<div class="row"><?php foreach ($K['rakaat'] as $r): ?><span class="tile" style="min-height:0;padding:8px 14px"><?= h($r[0]) ?>: <b><?= (int)$r[1] ?></b></span><?php endforeach; ?></div>
<p class="note">Rasulullah ﷺ menyuruh anak mulai salat sejak usia tujuh tahun (HR. Abu Dawud). Orang tua mengajak dengan lembut dan sabar.</p>
</div>
<?php langkah('salat.php', $K['salat']); require 'includes/footer.php'; ?>
