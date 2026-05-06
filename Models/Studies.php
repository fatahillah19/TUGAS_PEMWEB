<?php
function getStudies()
{
    global $dbh;
    $sql = 'SELECT studies.*, level.nama AS nama_level
            FROM studies
            JOIN level ON studies.idlevel = level.id
            ORDER BY studies.id ASC';
    $rs = $dbh->query($sql);
    return $rs->fetchAll(PDO::FETCH_ASSOC);
}

function getStudyById(int $id)
{
    global $dbh;
    $sql = 'SELECT * FROM studies WHERE id = ?';
    $ps = $dbh->prepare($sql);
    $ps->execute([$id]);
    return $ps->fetch(PDO::FETCH_ASSOC);
}

function createStudy(array $data): bool
{
    global $dbh;
    $sql = 'INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?, ?, ?, ?, ?)';
    $ps = $dbh->prepare($sql);
    return $ps->execute([
        $data['nama'],
        $data['idlevel'],
        $data['keterangan'],
        $data['tahun_lulus'],
        $data['foto_sekolah'],
    ]);
}

function updateStudy(int $id, array $data): bool
{
    global $dbh;
    $sql = 'UPDATE studies SET nama = ?, idlevel = ?, keterangan = ?, tahun_lulus = ?, foto_sekolah = ? WHERE id = ?';
    $ps = $dbh->prepare($sql);
    return $ps->execute([
        $data['nama'],
        $data['idlevel'],
        $data['keterangan'],
        $data['tahun_lulus'],
        $data['foto_sekolah'],
        $id,
    ]);
}

function deleteStudy(int $id): bool
{
    global $dbh;
    $sql = 'DELETE FROM studies WHERE id = ?';
    $ps = $dbh->prepare($sql);
    return $ps->execute([$id]);
}
?>