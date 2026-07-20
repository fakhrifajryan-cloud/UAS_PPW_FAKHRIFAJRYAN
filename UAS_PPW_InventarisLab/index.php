<?php
require_once 'config/database.php';

$basePath = '';
$activeMenu = 'dashboard';

// Ambil data ringkasan untuk kartu dashboard
$totalData = $pdo->query("SELECT COUNT(*) AS total FROM inventaris")->fetch()['total'];
$totalBaik = $pdo->query("SELECT COUNT(*) AS total FROM inventaris WHERE kondisi_barang = 'Baik'")->fetch()['total'];
$totalRusak = $pdo->query("SELECT COUNT(*) AS total FROM inventaris WHERE kondisi_barang = 'Rusak'")->fetch()['total'];
$totalUnit = $pdo->query("SELECT COALESCE(SUM(jumlah_barang), 0) AS total FROM inventaris")->fetch()['total'];

require_once 'includes/header.php';
?>

<div class="hero-lab">
    <div class="container">
        <h1>Sistem Inventaris Lab Komputer</h1>
        <p>
            SIMLAB membantu Admin Laboratorium STTI NIIT mencatat, memperbarui, dan memantau
            seluruh aset lab &mdash; komputer, monitor, proyektor, hingga perangkat pendukung lain &mdash;
            dari satu tempat, menggantikan pencatatan manual di Excel.
        </p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="stat-card stat-total">
                <div class="stat-label">Total Data Inventaris</div>
                <div class="stat-value"><?= (int) $totalData ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-good">
                <div class="stat-label">Barang Kondisi Baik</div>
                <div class="stat-value"><?= (int) $totalBaik ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-bad">
                <div class="stat-label">Barang Kondisi Rusak</div>
                <div class="stat-value"><?= (int) $totalRusak ?></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Unit Barang</div>
                <div class="stat-value"><?= (int) $totalUnit ?></div>
            </div>
        </div>
    </div>

    <div class="card-panel p-4 mt-4">
        <h5 class="mb-2">Kelola Data Inventaris</h5>
        <p class="text-muted mb-3">Tambah, ubah, atau hapus data inventaris laboratorium.</p>
        <a href="inventaris/index.php" class="btn btn-brand">Buka Data Inventaris &rarr;</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
