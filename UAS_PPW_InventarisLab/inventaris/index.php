<?php
require_once '../config/database.php';

$basePath = '../';
$activeMenu = 'inventaris';

$stmt = $pdo->query("SELECT * FROM inventaris ORDER BY id DESC");
$data = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Data Inventaris</h4>
            <small class="text-muted">Seluruh aset laboratorium tercatat di sini</small>
        </div>
        <a href="create.php" class="btn btn-brand">+ Tambah Barang</a>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <?php
        $messages = [
            'added'   => 'Data inventaris berhasil ditambahkan.',
            'updated' => 'Data inventaris berhasil diperbarui.',
            'deleted' => 'Data inventaris berhasil dihapus.',
        ];
        $msg = $messages[$_GET['status']] ?? null;
        ?>
        <?php if ($msg): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card-panel p-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data inventaris.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($data as $row): ?>
                        <tr>
                            <td><span class="kode-tag"><?= htmlspecialchars($row['kode_inventaris']) ?></span></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($row['kategori_barang']) ?></td>
                            <td><?= (int) $row['jumlah_barang'] ?></td>
                            <td>
                                <?php if ($row['kondisi_barang'] === 'Baik'): ?>
                                    <span class="badge badge-baik">Baik</span>
                                <?php else: ?>
                                    <span class="badge badge-rusak">Rusak</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['lokasi_penyimpanan']) ?></td>
                            <td class="text-end">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus data \'<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>\'?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
