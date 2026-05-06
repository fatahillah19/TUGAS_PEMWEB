<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses CRUD Level.</div>
<?php return; endif;

$pesan = '';

if (isset($_GET['hapus'])) {
    deleteLevel((int) $_GET['hapus']);
    $pesan = 'Data level berhasil dihapus.';
}

$data_level = getLevels();
?>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h4 class="mb-1">CRUD Level</h4>
                <p class="text-muted mb-0">Kelola data level di halaman form yang terpisah.</p>
            </div>
            <a class="btn btn-primary" href="index.php?hal=form_level">
                <i class="bi bi-plus-circle"></i> Tambah Level
            </a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Level</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($data_level)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data level.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($data_level as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <div class="d-flex flex-wrap justify-content-center gap-1">
                                <a class="btn btn-sm btn-info text-white" href="index.php?hal=detail_level&id=<?= (int) $row['id'] ?>" title="Preview">
                                    <i class="bi bi-eye"></i> Preview
                                </a>
                                <a class="btn btn-sm btn-warning" href="index.php?hal=form_level&id=<?= (int) $row['id'] ?>" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a class="btn btn-sm btn-danger" href="index.php?hal=level&hapus=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>