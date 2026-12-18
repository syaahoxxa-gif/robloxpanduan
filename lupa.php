<?php
require 'config.php'; require 'layout.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $u = trim($_POST['user'] ?? ''); $p = $_POST['pass'] ?? '';
    $ada = q('SELECT * FROM users WHERE user=?', [$u])->fetch();
    if (strlen($p) < 6) $pesan = 'Password baru minimal 6 karakter.';
    elseif ($ada && password_verify(strtolower(trim($_POST['kunci'] ?? '')), $ada['kunci'])) {
        q('UPDATE users SET pass=? WHERE id=?', [password_hash($p, PASSWORD_DEFAULT), $ada['id']]);
        go('index.php');
    } else $pesan = 'Username atau kata pemulihan salah.';
}
atas('Lupa password');
?>
<div class="card mx-auto" style="max-width:380px"><div class="card-body">
<h1 class="fs-4">Lupa password</h1>
<?php if ($pesan): ?><div class="alert alert-danger"><?= e($pesan) ?></div><?php endif ?>
<form method="post">
<input type="hidden" name="token" value="<?= token() ?>">
<input class="form-control mb-2" name="user" placeholder="Username" aria-label="Username" required>
<input class="form-control mb-2" name="kunci" placeholder="Kata pemulihan" aria-label="Kata pemulihan" required>
<input class="form-control mb-3" type="password" name="pass" placeholder="Password baru" aria-label="Password baru" required>
<button class="btn btn-primary w-100">Ganti password</button>
</form>
<p class="mt-3 mb-0"><a href="index.php">Kembali ke halaman masuk</a></p>
</div></div>
<?php bawah();
