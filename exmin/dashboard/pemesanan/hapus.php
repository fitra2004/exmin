<?php
include "../../config.php";
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: /login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pemesanan WHERE id_pemesanan = '$id'");

header("Location: index.php");
exit;