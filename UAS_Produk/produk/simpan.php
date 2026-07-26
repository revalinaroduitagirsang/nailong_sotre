<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
$kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

$id_user = $_SESSION['id_user'];

$foto = "";

// Upload Foto
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];
    $ukuran   = $_FILES['foto']['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $format = ['jpg', 'jpeg', 'png'];

    // Validasi format
    if (!in_array($ext, $format)) {
        echo "<script>
                alert('Format foto harus JPG, JPEG, atau PNG!');
                window.history.back();
              </script>";
        exit;
    }

    // Validasi ukuran (2 MB)
    if ($ukuran > 2 * 1024 * 1024) {
        echo "<script>
                alert('Ukuran foto maksimal 2 MB!');
                window.history.back();
              </script>";
        exit;
    }

    // Nama file baru agar tidak bentrok
    $namaBaru = time() . "_" . rand(100,999) . "." . $ext;

    // Pindahkan file
    if (move_uploaded_file($tmpFile, "../assets/upload/" . $namaBaru)) {
        $foto = $namaBaru;
    } else {
        echo "<script>
                alert('Upload foto gagal!');
                window.history.back();
              </script>";
        exit;
    }
}

$query = "INSERT INTO produk
(id_user, nama_produk, kategori, harga, stok, foto)
VALUES
('$id_user', '$nama_produk', '$kategori', '$harga', '$stok', '$foto')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>