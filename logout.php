<?php
session_start();
unset($_SESSION['USERS']);
header('location:index.php?hal=home');
?>