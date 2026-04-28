<?php
function getStudies(){
    global $dbh;
    // Gunakan JOIN agar nama_level muncul
    $sql = "SELECT studies.*, level.nama AS nama_level 
            FROM studies 
            JOIN level ON studies.idlevel = level.id";
    $rs = $dbh->query($sql);
    return $rs->fetchAll(PDO::FETCH_ASSOC);
}
?>