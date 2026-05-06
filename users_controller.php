<?php
session_start();

require_once 'koneksi.php';
require_once 'Models/Users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?hal=login');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['LOGIN_ERROR'] = 'Username dan password wajib diisi.';
    header('Location: index.php?hal=login');
    exit;
}

$model = new Users();
$data = $model->cekLogin([$username, $password]);

if ($data) {
    $_SESSION['USERS'] = $data;
    unset($_SESSION['LOGIN_ERROR']);
    header('Location: index.php?hal=home');
    exit;
}

$_SESSION['LOGIN_ERROR'] = 'User atau password salah.';
header('Location: index.php?hal=login');
exit;