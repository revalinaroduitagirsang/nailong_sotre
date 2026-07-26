<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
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

<h2>Tambah Produk</h2>

<form action="simpan.php" method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label for="nama_produk">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" required>
    </div>

    <div class="form-group">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" required>
    </div>

    <div class="form-group">
        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" required>
    </div>

    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" required>
    </div>

    <div class="form-group">
        <label for="foto">Foto Produk</label>
        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
    </div>

    <div class="form-button">
        <button type="submit" class="btn btn-tambah">Simpan</button>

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