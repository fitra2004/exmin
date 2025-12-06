<?php
include "../../config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM layanan WHERE id_layanan='$id'");

header("Location: index.php");
exit;
?>
