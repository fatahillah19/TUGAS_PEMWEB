<?php
// Ambil data menggunakan fungsi dari Models/Level.php
// Karena di index.php sudah include Models/Level.php, kita tinggal panggil
$data_level = getLevels(); 
?>

<div class="card">
    <div class="card-body">
        <h3>Data Level</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Level</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data_level as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nama'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>