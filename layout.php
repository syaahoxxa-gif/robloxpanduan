<?php
function atas($judul, $base = '')
{
    $GLOBALS['dasar'] = $base;
    $masuk = !empty($_SESSION['user']);
    $admin = $masuk && $_SESSION['role'] === 'admin'; ?>
    <!doctype html>
    <html lang="id" data-bs-theme="dark">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($judul) ?> | Panduan Roblox</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="<?= $base ?>assets/css/adminlte.min.css">
        <style>
            main:not(.app-main) {
                min-height: 100vh;
                display: grid;
                align-content: center
            }

            .app-header {
                background: #722f37 !important
            }

            .ubin {
                display: block;
                border-radius: 6px;
                padding: 1.5rem;
                color: #fff;
                background: #335fff;
                text-decoration: none;
                height: 100%;
                border-bottom: 6px solid #0003
            }

            .ubin:hover {
                color: #fff
            }

            .isi {
                white-space: pre-line;
                max-width: 70ch
            }

            .btn,
            .ubin,
            .card-img-top,
            .nav-link,
            .bi {
                transition: .2s
            }

            .btn:hover,
            .ubin:hover {
                transform: scale(1.05);
                filter: brightness(1.2)
            }

            .card-img-top:hover {
                filter: brightness(1.15)
            }

            .nav-link:hover .bi {
                transform: scale(1.25);
                color: #ffc107
            }
        </style>
    </head>

    <body class="<?= $masuk ? 'layout-fixed sidebar-expand-lg ' : '' ?>bg-body-tertiary">
        <div class="<?= $masuk ? 'app-wrapper' : '' ?>">
            <?php if ($masuk): ?>
                <nav class="app-header navbar navbar-expand bg-body">
                    <div class="container-fluid">
                        <ul class="navbar-nav">
                            <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                                    aria-label="Buka atau tutup menu"><i class="bi bi-list"></i></a></li>
                        </ul>
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item"><a class="nav-link" href="#" data-lte-toggle="fullscreen"
                                    aria-label="Layar penuh"><i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i><i
                                        data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i></a></li>
                            <li class="nav-item"><span class="nav-link"><i class="bi bi-person-circle"></i>
                                    <?= e($_SESSION['user']) ?></span></li>
                        </ul>
                    </div>
                </nav>
                <aside class="app-sidebar bg-body-secondary shadow">
                    <div class="sidebar-brand"><a class="brand-link" href="<?= $base ?>beranda.php"><i
                                class="bi bi-controller fs-4"></i> <span class="brand-text">Roblox Guide</span></a></div>
                    <div class="sidebar-wrapper">
                        <nav class="mt-2">
                            <ul class="nav sidebar-menu flex-column">
                                <?php $menu = [['beranda.php', 'house', 'Beranda']];
                                if (!$admin)
                                    foreach (q('SELECT * FROM genre ORDER BY id')->fetchAll() as $g)
                                        $menu[] = ['beranda.php?genre=' . $g['id'], 'joystick', $g['nama']];
                                if ($admin)
                                    $menu[] = ['admin/index.php', 'pencil-square', 'Kelola data'];
                                $menu[] = ['logout.php', 'box-arrow-right', 'Keluar'];
                                foreach ($menu as [$url, $ikon, $teks]): ?>
                                    <li class="nav-item"><a class="nav-link" href="<?= $base . $url ?>"><i
                                                class="nav-icon bi bi-<?= $ikon ?>"></i>
                                            <p><?= e($teks) ?></p>
                                        </a></li>
                                <?php endforeach ?>
                            </ul>
                            <hr>
                            <p class="px-3">Ver 1.0</p>
                        </nav>
                    </div>
                </aside>
            <?php endif ?>
            <main class="<?= $masuk ? 'app-main' : '' ?>">
                <?php if ($masuk): ?>
                    <div class="app-content-header">
                        <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h1 class="fs-3 mb-0">
                                <?= $judul === 'Beranda' ? 'Selamat Datang, ' . e($_SESSION['user']) . '...' : e($judul) ?></h1>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="<?= $base ?>beranda.php">Home</a></li>
                                <li class="breadcrumb-item active"><?= e($judul) ?></li>
                            </ol>
                        </div>
                    </div>
                <?php endif ?>
                <div class="app-content py-3">
                    <div class="container-fluid">
                    <?php }
function bawah()
{
    echo '</div></div></main>';
    if (!empty($_SESSION['user']))
        echo '<footer class="app-footer"><strong>Copyright &copy; 2026 Panduan Game Roblox.</strong></footer>';
    echo '</div><script src="' . $GLOBALS['dasar'] . 'assets/js/adminlte.min.js"></script></body></html>';
}
