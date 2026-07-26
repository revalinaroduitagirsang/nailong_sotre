<?php
include "../config/koneksi.php";

$id           = $_POST['id_produk'];
$nama_produk  = $_POST['nama_produk'];
$kategori     = $_POST['kategori'];
$harga        = $_POST['harga'];
$stok         = $_POST['stok'];

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_assoc($query);

$namaFoto = $data['foto'];

if ($_FILES['foto']['name'] != "") {

    $namaFoto = time() . "_" . $_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../assets/upload/" . $namaFoto
    );
}

mysqli_query($conn, "UPDATE produk SET
nama_produk='$nama_produk',
kategori='$kategori',
harga='$harga',
stok='$stok',
foto='$namaFoto'
WHERE id_produk='$id'");

header("Location:index.php");
exit;
?>