<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses CRUD Studies.</div>
<?php return; endif;

$pesan = '';

if (isset($_GET['hapus'])) {
    deleteStudy((int) $_GET['hapus']);
    $pesan = 'Data studies berhasil dihapus.';
}

$data_studies = getStudies();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h4 class="mb-1">CRUD Studies</h4>
                <p class="text-muted mb-0">Kelola data studies di halaman form yang terpisah.</p>
            </div>
            <a class="btn btn-primary" href="index.php?hal=form_studies">
                <i class="bi bi-plus-circle"></i> Tambah Studies
            </a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Sekolah</th>
                        <th>Level</th>
                        <th>Keterangan</th>
                        <th>Tahun</th>
                        <th>Foto</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_studies)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data studies.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($data_studies as $row): ?>
                        <tr>
                            <td><?= (int) $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['nama_level']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars((string) $row['tahun_lulus']) ?></td>
                            <td>
                                <?php if (!empty($row['foto_sekolah'])): ?>
                                    <img src="<?= htmlspecialchars($row['foto_sekolah']) ?>" alt="foto sekolah" style="height:40px; width:60px; object-fit:cover;">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap justify-content-center gap-1">
                                    <a class="btn btn-sm btn-info text-white" href="index.php?hal=detail_studies&id=<?= (int) $row['id'] ?>" title="Preview">
                                        <i class="bi bi-eye"></i> Preview
                                    </a>
                                    <a class="btn btn-sm btn-warning" href="index.php?hal=form_studies&id=<?= (int) $row['id'] ?>" title="Edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a class="btn btn-sm btn-danger" href="index.php?hal=studies&hapus=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus data ini?')" title="Hapus">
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