<?php
$data_studies = getStudies();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Riwayat Studi</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Sekolah</th>
                        <th>Level</th>
                        <th>Tahun Lulus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_studies as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['nama_level']) ?></td>
                            <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>