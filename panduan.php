<?php
require 'config.php'; require 'layout.php'; wajib_login();
$g = q('SELECT * FROM game WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$g) go('beranda.php');
atas($g['nama']);
?>
<p><a href="beranda.php?genre=<?= $g['id_genre'] ?>">Kembali ke daftar game</a></p>
<h1 class="fs-2">Panduan <?= e($g['nama']) ?></h1>
<?php $list = q('SELECT * FROM panduan WHERE id_game=? ORDER BY id', [$g['id']])->fetchAll();
foreach ($list as $p): ?>
<div class="card mb-3"><div class="card-body"><h2 class="fs-5"><?= e($p['judul']) ?></h2><div class="isi"><?= e($p['isi']) ?></div></div></div>
<?php endforeach;
if (!$list) echo '<p>Belum ada panduan untuk game ini.</p>';
$items = q('SELECT * FROM item WHERE id_game=? ORDER BY id', [$g['id']])->fetchAll();
if ($items): ?>
<h2 class="fs-4 mt-4">Item di dalam map</h2><div class="row g-3">
<?php foreach ($items as $it): ?>
<div class="col-sm-6 col-md-4"><div class="card h-100">
<?php if ($it['gambar']): ?><img class="card-img-top" style="height:180px;object-fit:contain" src="assets/image/<?= e($it['gambar']) ?>" alt="<?= e($it['nama']) ?>"><?php endif ?>
<div class="card-body"><h3 class="fs-5"><?= e($it['nama']) ?></h3><div class="isi"><?= e($it['kegunaan']) ?></div></div>
</div></div>
<?php endforeach ?></div>
<?php endif;
bawah();
