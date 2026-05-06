<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses CRUD Studies.</div>
<?php return; endif;

$pesan = '';
$editStudy = null;
$data_level = getLevels();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    $payload = [
        'nama' => trim($_POST['nama'] ?? ''),
        'idlevel' => (int) ($_POST['idlevel'] ?? 0),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
        'tahun_lulus' => trim($_POST['tahun_lulus'] ?? ''),
        'foto_sekolah' => trim($_POST['foto_sekolah'] ?? ''),
    ];

    if ($payload['nama'] === '' || $payload['idlevel'] === 0 || $payload['tahun_lulus'] === '') {
        $pesan = 'Nama, level, dan tahun lulus wajib diisi.';
    } else {
        if ($aksi === 'tambah') {
            createStudy($payload);
            $pesan = 'Data studies berhasil ditambahkan.';
        } elseif ($aksi === 'update' && $id > 0) {
            updateStudy($id, $payload);
            $pesan = 'Data studies berhasil diperbarui.';
        }
    }
}

if (isset($_GET['hapus'])) {
    deleteStudy((int) $_GET['hapus']);
    $pesan = 'Data studies berhasil dihapus.';
}

if (isset($_GET['edit'])) {
    $editStudy = getStudyById((int) $_GET['edit']);
}

$data_studies = getStudies();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Studies</h4>
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-2 mb-3">
            <input type="hidden" name="aksi" value="<?= $editStudy ? 'update' : 'tambah' ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($editStudy['id'] ?? '')) ?>">

            <div class="col-md-6">
                <input type="text" name="nama" class="form-control" placeholder="Nama sekolah" value="<?= htmlspecialchars($editStudy['nama'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <select name="idlevel" class="form-select" required>
                    <option value="">Pilih level</option>
                    <?php foreach ($data_level as $lvl): ?>
                        <option value="<?= (int) $lvl['id'] ?>" <?= ((int) ($editStudy['idlevel'] ?? 0) === (int) $lvl['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lvl['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="tahun_lulus" class="form-control" placeholder="Tahun lulus" value="<?= htmlspecialchars($editStudy['tahun_lulus'] ?? '') ?>" required>
            </div>
            <div class="col-md-8">
                <input type="text" name="foto_sekolah" class="form-control" placeholder="Path foto sekolah (contoh: Images/2.jpeg)" value="<?= htmlspecialchars($editStudy['foto_sekolah'] ?? '') ?>">
            </div>
            <div class="col-12">
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan"><?= htmlspecialchars($editStudy['keterangan'] ?? '') ?></textarea>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><?= $editStudy ? 'Update Studies' : 'Tambah Studies' ?></button>
            </div>
        </form>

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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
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
                                <a class="btn btn-sm btn-warning" href="index.php?hal=studies&edit=<?= (int) $row['id'] ?>">Edit</a>
                                <a class="btn btn-sm btn-danger" href="index.php?hal=studies&hapus=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>