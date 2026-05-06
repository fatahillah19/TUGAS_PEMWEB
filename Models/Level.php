<?php
function getLevels()
{
    global $dbh;
    $sql = 'SELECT * FROM level ORDER BY id ASC';
    $rs = $dbh->query($sql);
    return $rs->fetchAll(PDO::FETCH_ASSOC);
}

function getLevelById(int $id)
{
    global $dbh;
    $sql = 'SELECT * FROM level WHERE id = ?';
    $ps = $dbh->prepare($sql);
    $ps->execute([$id]);
    return $ps->fetch(PDO::FETCH_ASSOC);
}

function createLevel(string $nama): bool
{
    global $dbh;
    $sql = 'INSERT INTO level (nama) VALUES (?)';
    $ps = $dbh->prepare($sql);
    return $ps->execute([$nama]);
}

function updateLevel(int $id, string $nama): bool
{
    global $dbh;
    $sql = 'UPDATE level SET nama = ? WHERE id = ?';
    $ps = $dbh->prepare($sql);
    return $ps->execute([$nama, $id]);
}

function deleteLevel(int $id): bool
{
    global $dbh;
    $sql = 'DELETE FROM level WHERE id = ?';
    $ps = $dbh->prepare($sql);
    return $ps->execute([$id]);
}
?>