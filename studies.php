<?php
// Ambil data menggunakan fungsi dari Models/Studies.php
$data_studies = getStudies(); 
?>

<div class="card">
    <div class="card-body">
        <h3>Data Studies</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sekolah</th>
                    <th>Level</th>
                    <th>Tahun</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data_studies as $row): ?>
                <tr>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nama_level'] ?></td>
                    <td><?= $row['tahun_lulus'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>