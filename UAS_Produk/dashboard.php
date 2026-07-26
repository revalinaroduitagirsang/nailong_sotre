<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Hitung total produk
$query = mysqli_query($conn, "SELECT * FROM produk");
$total = mysqli_num_rows($query);

// Jika session nama belum ada, gunakan username
$nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-top">
        <h2>Dashboard</h2>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>
    </div>

    <div class="hero">

        <h1>📦 Sistem Informasi Produk</h1>

        <p class="welcome">
            Halo, <strong><?= htmlspecialchars($nama); ?></strong> 👋
        </p>

        <p>
            Selamat datang di <b>Nailong Store</b>.<br>
            Kelola data produk dengan mudah, cepat, dan efisien.
        </p>

        <a href="produk/index.php" class="btn">
            📋 Kelola Produk
        </a>

    </div>

    <div class="dashboard-card">

        <div class="card-item">
            <div class="icon">📦</div>
            <h3>Total Produk</h3>
            <h2><?= $total; ?></h2>
        </div>

        <div class="card-item">
            <div class="icon">👤</div>
            <h3>Admin</h3>
            <h2>1</h2>
        </div>

        <div class="card-item">
            <div class="icon">💾</div>
            <h3>Status</h3>
            <h2>Aktif</h2>
        </div>

    </div>

    <div class="tips-box">
        <h3>💡 Tips</h3>

        <p>
            Pastikan stok produk selalu diperbarui agar informasi yang ditampilkan tetap akurat.
        </p>
    </div>

</div>

<footer>
    <p>&copy; 2026 Sistem Informasi Produk | Pemrograman Web Dasar</p>
</footer>

</body>
</html>