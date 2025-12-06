<?php
session_start();
include "config.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = "user";

// cek username sudah ada atau belum
$cek = mysqli_query($conn, "SELECT username FROM users WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    $_SESSION['msg'] = "Username sudah digunakan!";
    header("Location: register.php");
    exit;
}

// simpan data
$q = mysqli_query($conn, 
    "INSERT INTO users(nama, username, password, role, dibuat_pada) 
     VALUES('$nama', '$username', '$password', '$role', NOW())");

if($q){
    $_SESSION['msg'] = "Registrasi berhasil! Silahkan login.";
    header("Location: login.php");
} else {
    $_SESSION['msg'] = "Pendaftaran gagal!";
    header("Location: register.php");
}
