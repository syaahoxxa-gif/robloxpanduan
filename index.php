<?php
require 'config.php'; require 'layout.php';
if (!empty($_SESSION['user'])) go('beranda.php');
$daftar = isset($daftar);
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $u = trim($_POST['user'] ?? ''); $p = $_POST['pass'] ?? '';
    $ada = q('SELECT * FROM users WHERE user=?', [$u])->fetch();
    if ($daftar) {
        if (strlen($u) < 3 || strlen($u) > 20 || strlen($p) < 6 || strlen(trim($_POST['kunci'] ?? '')) < 3) $pesan = 'Username 3-20 karakter, password minimal 6, kata pemulihan minimal 3.';
        elseif ($ada) $pesan = 'Username sudah dipakai, pilih yang lain.';
        else {
            q("INSERT INTO users (user,pass,role,kunci) VALUES (?,?,'user',?)", [$u, password_hash($p, PASSWORD_DEFAULT), password_hash(strtolower(trim($_POST['kunci'])), PASSWORD_DEFAULT)]);
            go('index.php?baru=1');
        }
    } elseif ($ada && password_verify($p, $ada['pass'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $ada['user']; $_SESSION['role'] = $ada['role'];
        go($ada['role'] === 'admin' ? 'admin/index.php' : 'beranda.php');
    } else $pesan = 'Username atau password salah.';
}
atas($daftar ? 'Daftar' : 'Masuk');
?>
<div class="card mx-auto" style="max-width:380px"><div class="card-body">
<h1 class="fs-4"><?= $daftar ? 'Buat akun' : 'Masuk' ?></h1>
<p class="text-secondary">Sistem Informasi Database dan Panduan Game Roblox</p>
<?php if (isset($_GET['baru'])): ?><div class="alert alert-success">Akun dibuat. Silakan masuk.</div><?php endif ?>
<?php if ($pesan): ?><div class="alert alert-danger"><?= e($pesan) ?></div><?php endif ?>
<form method="post">
<input type="hidden" name="token" value="<?= token() ?>">
<input class="form-control mb-2" name="user" placeholder="Username" aria-label="Username" required>
<input class="form-control mb-3" type="password" name="pass" placeholder="Password" aria-label="Password" required>
<?php if ($daftar): ?><input class="form-control mb-3" name="kunci" placeholder="Kata pemulihan (untuk lupa password)" aria-label="Kata pemulihan" required><?php endif ?>
<button class="btn btn-primary w-100"><?= $daftar ? 'Daftar' : 'Masuk' ?></button>
</form>
<p class="mt-3 mb-0"><?= $daftar ? '<a href="index.php">Sudah punya akun? Masuk</a>' : '<a href="register.php">Belum punya akun? Daftar</a>' ?></p>
<?php if (!$daftar): ?><p class="mt-2 mb-0"><a href="lupa.php">Lupa password?</a></p><?php endif ?>
</div></div>
<?php bawah();
