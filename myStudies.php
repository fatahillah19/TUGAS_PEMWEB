<?php
// Sertakan Modelnya
include_once 'Models/Level.php';
include_once 'Models/Studies.php';

// Ambil datanya
$data_level = getLevels();
$data_studies = getStudies();
?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nama Sekolah</th>
            <th>Level</th>
            <th>Tahun Lulus</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data_studies as $row) : ?>
        <tr>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nama_level'] ?></td>
            <td><?= $row['tahun_lulus'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>