<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Sistem Informasi Produk</h1>
    <p>Kelola data produk dengan mudah dan efisien</p>
</header>

<nav>
    <a href="../dashboard.php">Dashboard</a>
    <a href="index.php">Data Produk</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">

    <h2>Edit Produk</h2>

    <form action="update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id_produk" value="<?= $data['id_produk']; ?>">
        <input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="<?= $data['nama_produk']; ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= $data['kategori']; ?>" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label><br>

            <?php if($data['foto'] != ""){ ?>
                <img src="../assets/upload/<?= $data['foto']; ?>" width="120" style="border-radius:10px;">
            <?php }else{ ?>
                Tidak ada foto.
            <?php } ?>
        </div>

        <div class="form-group">
            <label>Ganti Foto</label>
            <input type="file" name="foto">
        </div>

        <div class="form-button">
            <button type="submit" class="btn btn-tambah">
                Update
            </button>

            <a href="index.php" class="btn btn-edit">
                Kembali
            </a>
        </div>

    </form>

</div>

<footer>
    <p>&copy; 2026 Sistem Informasi Produk | Pemrograman Web Dasar</p>
</footer>
<script src="../assets/js/validasi.js"></script>
</body>
</html>