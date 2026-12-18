<?php
require '../config.php';
require '../layout.php';
wajib_admin();
// Satu halaman CRUD untuk semua tabel. Format kolom: nama => [label, tipe]
$tabel = [
  'genre' => ['nama' => ['Nama genre', 'text'], 'deskripsi' => ['Deskripsi', 'textarea']],
  'game' => ['id_genre' => ['Genre', 'genre'], 'nama' => ['Nama game', 'text'], 'deskripsi' => ['Deskripsi', 'textarea'], 'kesulitan' => ['Kesulitan', 'level'], 'gambar' => ['Gambar game', 'gambar']],
  'panduan' => ['id_game' => ['Game', 'game'], 'judul' => ['Judul', 'text'], 'isi' => ['Isi panduan', 'textarea']],
  'item' => ['id_game' => ['Game', 'game'], 'nama' => ['Nama item', 'text'], 'kegunaan' => ['Kegunaan', 'textarea'], 'gambar' => ['Gambar (JPG/PNG, maks. 2 MB)', 'gambar']],
  'pengumuman' => ['judul' => ['Judul', 'text'], 'isi' => ['Isi pengumuman', 'textarea']],
];
$t = $_GET['t'] ?? 'genre';
if (!isset($tabel[$t]))
  $t = 'genre';
$kolom = $tabel[$t];
$id = (int) ($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token();
  if (isset($_POST['hapus']))
    q("DELETE FROM $t WHERE id=?", [(int) $_POST['hapus']]);
  else {
    $isi = [];
    foreach ($kolom as $k => [$label, $tipe]) {
      if ($tipe !== 'gambar') {
        $isi[$k] = trim($_POST[$k] ?? '');
        continue;
      }
      $file = $_FILES[$k] ?? null;
      if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE)
        continue; // gambar lama tetap dipakai
      $info = $file['error'] === UPLOAD_ERR_OK ? getimagesize($file['tmp_name']) : false;
      $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$info[2] ?? 0] ?? null;
      if (!$ext || $file['size'] > 2 * 1024 * 1024)
        exit('Gambar harus JPG/PNG maksimal 2 MB. Tekan tombol kembali.');
      $baru = bin2hex(random_bytes(8)) . ".$ext";
      if (!move_uploaded_file($file['tmp_name'], "../assets/image/$baru"))
        exit('Gagal menyimpan gambar. Cek izin folder uploads.');
      $isi[$k] = $baru;
    }
    $nama = array_keys($isi);
    $nilai = array_values($isi);
    if ($id)
      q("UPDATE $t SET " . implode('=?,', $nama) . "=? WHERE id=?", [...$nilai, $id]);
    else
      q("INSERT INTO $t (" . implode(',', $nama) . ") VALUES (" . rtrim(str_repeat('?,', count($nama)), ',') . ")", $nilai);
  }
  go("index.php?t=$t");
}
$data = $id ? q("SELECT * FROM $t WHERE id=?", [$id])->fetch() : [];
atas('Kelola ' . $t, '../');
?>
<ul class="nav nav-pills mb-3"><?php foreach ($tabel as $n => $x): ?>
    <li class="nav-item"><a class="nav-link <?= $n === $t ? 'active' : '' ?>" href="?t=<?= $n ?>"><?= ucfirst($n) ?></a>
    </li><?php endforeach ?>
</ul>
<div class="card mb-3">
  <form method="post" enctype="multipart/form-data" class="card-body">
    <h2 class="fs-5"><?= $id ? 'Edit' : 'Tambah' ?> <?= $t ?></h2>
    <input type="hidden" name="token" value="<?= token() ?>">
    <?php foreach ($kolom as $k => [$label, $tipe]):
      $v = $data[$k] ?? ''; ?>
      <label class="form-label w-100"><?= $label ?>
        <?php if ($tipe === 'textarea'): ?><textarea class="form-control" name="<?= $k ?>" rows="4"
            required><?= e($v) ?></textarea>
        <?php elseif ($tipe === 'text'): ?><input class="form-control" name="<?= $k ?>" value="<?= e($v) ?>"
            maxlength="100" required>
        <?php elseif ($tipe === 'gambar'): ?><input class="form-control" type="file" name="<?= $k ?>"
            accept=".jpg,.jpeg,.png">
          <?php if ($v): ?><img src="../assets/image/<?= e($v) ?>" alt="Gambar saat ini" width="120"
              class="mt-2 rounded"><?php endif ?>
        <?php else:
          $opsi = $tipe === 'level' ? ['Mudah' => 'Mudah', 'Sedang' => 'Sedang', 'Sulit' => 'Sulit']
            : q("SELECT id, nama FROM $tipe ORDER BY nama")->fetchAll(PDO::FETCH_KEY_PAIR); ?>
          <select class="form-select" name="<?= $k ?>" required><?php foreach ($opsi as $o => $n): ?>
              <option value="<?= e($o) ?>" <?= (string) $o === (string) $v ? 'selected' : '' ?>><?= e($n) ?></option>
            <?php endforeach ?>
          </select>
        <?php endif ?></label>
    <?php endforeach ?>
    <button class="btn btn-success">Simpan</button>
    <?php if ($id): ?><a class="btn btn-secondary" href="?t=<?= $t ?>">Batal</a><?php endif ?>
  </form>
</div>
<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped">
      <tr>
        <th>No</th>
        <th><?= $t === 'panduan' ? 'Judul' : 'Nama' ?></th>
        <th>Opsi</th>
      </tr>
      <?php foreach (q("SELECT * FROM $t ORDER BY id")->fetchAll() as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= e($r['nama'] ?? $r['judul']) ?></td>
          <td class="d-flex gap-2">
            <a class="btn btn-sm btn-warning" href="?t=<?= $t ?>&id=<?= $r['id'] ?>">Edit</a>
            <form method="post" onsubmit="return confirm('Hapus data ini beserta data di dalamnya?')">
              <input type="hidden" name="token" value="<?= token() ?>"><button class="btn btn-sm btn-danger" name="hapus"
                value="<?= $r['id'] ?>">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
    </table>
  </div>
</div>
<?php bawah();
