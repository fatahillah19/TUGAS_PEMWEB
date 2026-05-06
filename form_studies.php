<?php
if (!isset($_SESSION['USERS'])): ?>
    <div class="alert alert-warning">Silakan login terlebih dahulu untuk mengakses form Studies.</div>
<?php return; endif;


$pesan = '';
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$editStudy = $id > 0 ? getStudyById($id) : null;
$data_level = getLevels();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [
        'nama' => trim($_POST['nama'] ?? ''),
        'idlevel' => (int) ($_POST['idlevel'] ?? 0),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
        'tahun_lulus' => trim($_POST['tahun_lulus'] ?? ''),
        'foto_sekolah' => trim($_POST['foto_sekolah'] ?? ''),
    ];

    if ($payload['nama'] === '' || $payload['idlevel'] === 0 || $payload['tahun_lulus'] === '') {
        $pesan = 'Nama, level, dan tahun lulus wajib diisi.';
        $editStudy = array_merge($editStudy ?: [], $payload);
    } else {
        if ($id > 0) {
            updateStudy($id, $payload);
            header('Location: index.php?hal=studies');
            exit;
        }

        createStudy($payload);
        header('Location: index.php?hal=studies');
        exit;
    }
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1"><?= $editStudy ? 'Edit Studies' : 'Tambah Studies' ?></h4>
                <p class="text-muted mb-0">Isi data studies pada halaman terpisah ini.</p>
            </div>
            <a class="btn btn-outline-secondary" href="index.php?hal=studies">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($editStudy['id'] ?? $id ?: '')) ?>">

            <div class="col-md-6">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama sekolah" value="<?= htmlspecialchars($editStudy['nama'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Level Pendidikan</label>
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
                <label class="form-label">Tahun Lulus</label>
                <input type="number" name="tahun_lulus" class="form-control" placeholder="Tahun lulus" value="<?= htmlspecialchars($editStudy['tahun_lulus'] ?? '') ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Path Foto Sekolah</label>
                <input type="text" name="foto_sekolah" class="form-control" placeholder="Contoh: Images/2.jpeg" value="<?= htmlspecialchars($editStudy['foto_sekolah'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan"><?= htmlspecialchars($editStudy['keterangan'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> <?= $editStudy ? 'Update Studies' : 'Simpan Studies' ?>
                </button>
                <a href="index.php?hal=studies" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
