<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses CRUD Level.</div>
<?php return; endif;

$pesan = '';
$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($nama === '') {
        $pesan = 'Nama level wajib diisi.';
    } else {
        if ($aksi === 'tambah') {
            createLevel($nama);
            $pesan = 'Data level berhasil ditambahkan.';
        } elseif ($aksi === 'update' && $id > 0) {
            updateLevel($id, $nama);
            $pesan = 'Data level berhasil diperbarui.';
        }
    }
}

if (isset($_GET['hapus'])) {
    deleteLevel((int) $_GET['hapus']);
    $pesan = 'Data level berhasil dihapus.';
}

if (isset($_GET['edit'])) {
    $editData = getLevelById((int) $_GET['edit']);
}

$data_level = getLevels();
?>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h4 class="mb-3">CRUD Level</h4>
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-2 mb-3">
            <input type="hidden" name="aksi" value="<?= $editData ? 'update' : 'tambah' ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($editData['id'] ?? '')) ?>">
            <div class="col-md-8">
                <input type="text" name="nama" class="form-control" placeholder="Nama level" value="<?= htmlspecialchars($editData['nama'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><?= $editData ? 'Update Level' : 'Tambah Level' ?></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Level</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data_level as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="index.php?hal=level&edit=<?= (int) $row['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?hal=level&hapus=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>