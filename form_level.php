<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses form Level.</div>
<?php return; endif;

$pesan = '';
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$editData = $id > 0 ? getLevelById($id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '') {
        $pesan = 'Nama level wajib diisi.';
        $editData = array_merge($editData ?: [], ['nama' => $nama]);
    } else {
        if ($id > 0) {
            updateLevel($id, $nama);
            header('Location: index.php?hal=level');
            exit;
        }

        createLevel($nama);
        header('Location: index.php?hal=level');
        exit;
    }
}
?>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1"><?= $editData ? 'Edit Level' : 'Tambah Level' ?></h4>
                <p class="text-muted mb-0">Isi data level pada halaman terpisah ini.</p>
            </div>
            <a class="btn btn-outline-secondary" href="index.php?hal=level">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($editData['id'] ?? $id ?: '')) ?>">
            <div class="col-md-8">
                <label class="form-label">Nama Level</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama level" value="<?= htmlspecialchars($editData['nama'] ?? '') ?>" required>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> <?= $editData ? 'Update Level' : 'Simpan Level' ?>
                </button>
                <a href="index.php?hal=level" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>