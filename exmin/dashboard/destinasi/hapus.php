<?php
include "../../config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM destinasi WHERE id_destinasi='$id'");

header("Location: index.php");
exit;
?>
