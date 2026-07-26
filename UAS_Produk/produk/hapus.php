<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

// Ambil nama file foto
$query = mysqli_query($conn, "SELECT foto FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_assoc($query);

// Hapus foto jika ada
if (!empty($data['foto']) && file_exists("../assets/upload/" . $data['foto'])) {
    unlink("../assets/upload/" . $data['foto']);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");

header("Location: index.php");
exit;
?>