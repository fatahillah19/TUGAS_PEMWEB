<?php
$id = (int) ($_GET['id'] ?? 0);
$row = $id > 0 ? getLevelById($id) : null;
?>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <?php if (!$row): ?>
            <div class="alert alert-warning mb-0">Data level tidak ditemukan.</div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Preview Level</h4>
                <a href="index.php?hal=level" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) $row['id']) ?></dd>

                <dt class="col-sm-3">Nama Level</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($row['nama']) ?></dd>
            </dl>

            <a href="index.php?hal=form_level&id=<?= (int) $row['id'] ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        <?php endif; ?>
    </div>
</div>