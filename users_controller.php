<?php
session_start();
include "koneksi.php";

$username=$_POST['username'];
$password=md5($_POST['password']);

$query=mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
AND password='$password'
");

$data=mysqli_fetch_assoc($query);

if($data){
$_SESSION['USERS']=$data;
header("Location:index.php");
exit();
}else{
echo "User atau password salah";
}
?>