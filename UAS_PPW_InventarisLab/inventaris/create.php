<?php
require_once '../config/database.php';

$basePath = '../';
$activeMenu = 'inventaris';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_inventaris'] ?? '');
    $nama = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori_barang'] ?? '');
    $jumlah = (int) ($_POST['jumlah_barang'] ?? 0);
    $kondisi = $_POST['kondisi_barang'] ?? 'Baik';
    $lokasi = trim($_POST['lokasi_penyimpanan'] ?? '');

    if ($kode === '') $errors[] = 'Kode Inventaris wajib diisi.';
    if ($nama === '') $errors[] = 'Nama Barang wajib diisi.';
    if ($kategori === '') $errors[] = 'Kategori Barang wajib diisi.';
    if ($jumlah < 0) $errors[] = 'Jumlah Barang tidak boleh negatif.';
    if (!in_array($kondisi, ['Baik', 'Rusak'], true)) $errors[] = 'Kondisi Barang tidak valid.';
    if ($lokasi === '') $errors[] = 'Lokasi Penyimpanan wajib diisi.';

    if (empty($errors)) {
        // Cek duplikasi kode inventaris
        $check = $pdo->prepare("SELECT id FROM inventaris WHERE kode_inventaris = ?");
        $check->execute([$kode]);
        if ($check->fetch()) {
            $errors[] = 'Kode Inventaris sudah digunakan.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO inventaris (kode_inventaris, nama_barang, kategori_barang, jumlah_barang, kondisi_barang, lokasi_penyimpanan)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$kode, $nama, $kategori, $jumlah, $kondisi, $lokasi]);

        header('Location: index.php?status=added');
        exit;
    }
}

require_once '../includes/header.php';
?>

<div class="container py-4">
    <h4 class="mb-3">Tambah Data Inventaris</h4>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card-panel p-4">
        <form method="post" action="create.php">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kode Inventaris</label>
                    <input type="text" name="kode_inventaris" class="form-control" placeholder="Contoh: INV-007"
                           value="<?= htmlspecialchars($_POST['kode_inventaris'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori Barang</label>
                    <input type="text" name="kategori_barang" class="form-control" placeholder="Contoh: Komputer, Monitor, Proyektor"
                           value="<?= htmlspecialchars($_POST['kategori_barang'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number" min="0" name="jumlah_barang" class="form-control"
                           value="<?= htmlspecialchars($_POST['jumlah_barang'] ?? '0') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kondisi Barang</label>
                    <select name="kondisi_barang" class="form-select" required>
                        <option value="Baik" <?= (($_POST['kondisi_barang'] ?? '') === 'Baik') ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak" <?= (($_POST['kondisi_barang'] ?? '') === 'Rusak') ? 'selected' : '' ?>>Rusak</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lokasi Penyimpanan</label>
                    <input type="text" name="lokasi_penyimpanan" class="form-control" placeholder="Contoh: Lab Komputer 1"
                           value="<?= htmlspecialchars($_POST['lokasi_penyimpanan'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand">Simpan</button>
                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
