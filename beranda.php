<?php
require 'config.php'; require 'layout.php'; wajib_login();
$cari = trim($_GET['cari'] ?? '');
$id = (int)($_GET['genre'] ?? 0);
atas('Beranda');
?>
<?php foreach (q('SELECT * FROM pengumuman ORDER BY id DESC LIMIT 3')->fetchAll() as $p): ?>
<div class="alert alert-info"><strong><?= e($p['judul']) ?></strong><div class="isi"><?= e($p['isi']) ?></div></div>
<?php endforeach ?>
<form class="d-flex gap-2 mb-4"><input class="form-control" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama game" aria-label="Cari nama game"><button class="btn btn-primary">Cari</button></form>
<?php if ($cari === '' && !$id): ?>
<h1 class="fs-3 mb-3">Pilih genre</h1><div class="row g-3">
<?php $warna = ['#335fff', '#8b1e2d', '#0f7a4a'];
foreach (q('SELECT * FROM genre ORDER BY id')->fetchAll() as $i => $g): ?>
<div class="col-md-4"><a class="ubin" style="background:<?= $warna[$i % 3] ?>" href="?genre=<?= $g['id'] ?>">
<h2 class="fs-3"><?= e($g['nama']) ?></h2><p class="mb-0"><?= e($g['deskripsi']) ?></p></a></div>
<?php endforeach ?></div>
<?php else:
$games = $cari !== ''
    ? q('SELECT * FROM game WHERE nama LIKE ? ORDER BY nama', ["%$cari%"])->fetchAll()
    : q('SELECT * FROM game WHERE id_genre=? ORDER BY id', [$id])->fetchAll(); ?>
<p><a href="beranda.php">Kembali ke daftar genre</a></p>
<div class="row g-3">
<?php foreach ($games as $g): ?>
<div class="col-md-4"><div class="card h-100">
<?php if ($g['gambar']): ?><img class="card-img-top" style="height:180px;object-fit:cover" src="assets/image/<?= e($g['gambar']) ?>" alt="<?= e($g['nama']) ?>"><?php endif ?>
<div class="card-body">
<h2 class="fs-5"><?= e($g['nama']) ?></h2><p><?= e($g['deskripsi']) ?></p>
<p class="text-secondary">Kesulitan: <?= e($g['kesulitan']) ?></p>
<a class="btn btn-primary" href="panduan.php?id=<?= $g['id'] ?>">Baca panduan</a>
</div></div></div>
<?php endforeach ?></div>
<?php if (!$games): ?><p>Game tidak ditemukan. Coba kata kunci lain.</p><?php endif; endif; bawah();
