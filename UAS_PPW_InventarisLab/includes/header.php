<?php
// $basePath dan $activeMenu WAJIB di-set oleh halaman yang meng-include file ini.
// $basePath : path relatif menuju folder root (contoh: '' untuk root, '../' untuk sub-folder)
// $activeMenu : 'dashboard' atau 'inventaris' untuk menandai menu aktif
$basePath = $basePath ?? '';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMLAB - Sistem Inventaris Lab Komputer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-lab">
    <div class="container">
        <a class="navbar-brand" href="<?= $basePath ?>index.php">SIMLAB &middot; STTI NIIT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= $basePath ?>index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeMenu === 'inventaris' ? 'active' : '' ?>" href="<?= $basePath ?>inventaris/index.php">Data Inventaris</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
