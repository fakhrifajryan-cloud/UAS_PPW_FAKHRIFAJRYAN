<?php
require_once '../config/database.php';

$basePath = '../';
$activeMenu = 'inventaris';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM inventaris WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}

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
        // Cek duplikasi kode inventaris pada baris lain
        $check = $pdo->prepare("SELECT id FROM inventaris WHERE kode_inventaris = ? AND id != ?");
        $check->execute([$kode, $id]);
        if ($check->fetch()) {
            $errors[] = 'Kode Inventaris sudah digunakan oleh data lain.';
        }
    }

    if (empty($errors)) {
        $update = $pdo->prepare(
            "UPDATE inventaris
             SET kode_inventaris = ?, nama_barang = ?, kategori_barang = ?, jumlah_barang = ?, kondisi_barang = ?, lokasi_penyimpanan = ?
             WHERE id = ?"
        );
        $update->execute([$kode, $nama, $kategori, $jumlah, $kondisi, $lokasi, $id]);

        header('Location: index.php?status=updated');
        exit;
    }

    // Supaya form tetap menampilkan input yang baru diketik jika ada error
    $item = array_merge($item, $_POST);
}

require_once '../includes/header.php';
?>

<div class="container py-4">
    <h4 class="mb-3">Edit Data Inventaris</h4>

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
        <form method="post" action="edit.php?id=<?= $id ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kode Inventaris</label>
                    <input type="text" name="kode_inventaris" class="form-control"
                           value="<?= htmlspecialchars($item['kode_inventaris']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="<?= htmlspecialchars($item['nama_barang']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori Barang</label>
                    <input type="text" name="kategori_barang" class="form-control"
                           value="<?= htmlspecialchars($item['kategori_barang']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number" min="0" name="jumlah_barang" class="form-control"
                           value="<?= htmlspecialchars($item['jumlah_barang']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kondisi Barang</label>
                    <select name="kondisi_barang" class="form-select" required>
                        <option value="Baik" <?= ($item['kondisi_barang'] === 'Baik') ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak" <?= ($item['kondisi_barang'] === 'Rusak') ? 'selected' : '' ?>>Rusak</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lokasi Penyimpanan</label>
                    <input type="text" name="lokasi_penyimpanan" class="form-control"
                           value="<?= htmlspecialchars($item['lokasi_penyimpanan']) ?>" required>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand">Update</button>
                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
