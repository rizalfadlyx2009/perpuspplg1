<?php
$root = dirname(__DIR__, 3);
include $root . "/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tbl_buku WHERE idbuku='$id'");

header("Location: ../../index.php?page=buku");
exit;
?>