<?php
$id = (int) ($_GET['id'] ?? 0);
$row = $id > 0 ? getStudyById($id) : null;
$level = $row ? getLevelById((int) $row['idlevel']) : null;
?>

<div class="card p-4 shadow-sm">
    <?php if (!$row): ?>
        <div class="alert alert-warning mb-0">Data studies tidak ditemukan.</div>
    <?php else: ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Preview Studies</h4>
            <a href="index.php?hal=studies" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row align-items-center">
            <div class="col-md-4 text-center mb-3 mb-md-0">
                <?php if (!empty($row['foto_sekolah'])): ?>
                    <img src="<?= htmlspecialchars($row['foto_sekolah']) ?>"
                         alt="Foto <?= htmlspecialchars($row['nama']) ?>"
                         class="img-fluid rounded"
                         style="max-height:250px; object-fit:cover;">
                <?php else: ?>
                    <div class="bg-light border rounded p-5 text-muted">Tidak ada foto</div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <h5 class="mb-3"><?= htmlspecialchars($row['nama']) ?></h5>
                <p><strong>Level Pendidikan:</strong> <?= htmlspecialchars($level['nama'] ?? '-') ?></p>
                <p><strong>Keterangan:</strong> <?= htmlspecialchars($row['keterangan'] ?? '-') ?></p>
                <p><strong>Tahun Lulus:</strong> <?= htmlspecialchars((string) $row['tahun_lulus']) ?></p>

                <a href="index.php?hal=form_studies&id=<?= (int) $row['id'] ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>