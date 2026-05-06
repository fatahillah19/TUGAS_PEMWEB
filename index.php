<?php
session_start();

include_once 'koneksi.php';
include_once 'Models/Level.php';
include_once 'Models/Studies.php';
include_once 'Models/Users.php';

$allowedPages = [
    'home',
    'about',
    'kontak',
    'login',
    'level',
    'form_level',
    'detail_level',
    'studies',
    'form_studies',
    'detail_studies',
    'myStudies',
];

$page = $_GET['hal'] ?? 'home';
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row g-3">
            <div class="col-12"><?php include_once 'layout/header.php'; ?></div>
            <div class="col-12"><?php include_once 'layout/menu.php'; ?></div>

            <div class="col-lg-3"><?php include_once 'layout/sidebar.php'; ?></div>
            <div class="col-lg-9"><?php include_once $page . '.php'; ?></div>

            <div class="col-12"><?php include_once 'layout/footer.php'; ?></div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>