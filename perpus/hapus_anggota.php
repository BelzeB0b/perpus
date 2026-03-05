<?php
ob_start();
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota = '$id'");

header("Location: tampil_anggota.php");
exit();
?>