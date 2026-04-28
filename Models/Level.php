<?php
function getLevels(){
    global $dbh; // Panggil koneksi PDO dari koneksi.php
    $sql = "SELECT * FROM level";
    $rs = $dbh->query($sql);
    return $rs->fetchAll(PDO::FETCH_ASSOC);
}
?>