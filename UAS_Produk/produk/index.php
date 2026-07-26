<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Searching
$cari = "";
$where = "";

if (isset($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where = "WHERE nama_produk LIKE '%$cari%'";
}

// Pagination
$batas = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$mulai = ($halaman - 1) * $batas;

// Hitung jumlah data
$totalData = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM produk $where")
);

$totalHalaman = ceil($totalData / $batas);

// Ambil data
$query = mysqli_query($conn,"
SELECT * FROM produk
$where
LIMIT $mulai,$batas
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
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

<h2>Data Produk</h2>

<div class="toolbar">
    <a href="tambah.php" class="btn btn-tambah">
        + Tambah Produk
    </a>
</div>

<form method="GET">

    <input
        type="text"
        name="cari"
        placeholder="Cari produk..."
        value="<?= $cari ?>">

    <button type="submit">Cari</button>

    <a href="index.php" class="btn btn-edit">
        Reset
    </a>

</form>

<table>

<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>

<?php
$no = $mulai + 1;

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_produk']; ?></td>

<td><?= $data['kategori']; ?></td>

<td>
Rp <?= number_format($data['harga'],0,',','.'); ?>
</td>

<td><?= $data['stok']; ?></td>

<td>

<?php
if($data['foto'] != ""){
?>

<img src="../assets/upload/<?= $data['foto']; ?>" width="70">

<?php
}else{
    echo "-";
}
?>

</td>

<td>

<div class="aksi">

<a href="edit.php?id=<?= $data['id_produk']; ?>" class="btn btn-edit">
    Edit
</a>

<a href="hapus.php?id=<?= $data['id_produk']; ?>"
class="btn btn-hapus"
onclick="return confirm('Yakin ingin menghapus data?')">
    Hapus
</a>

</div>

</td>

</tr>

<?php
}
?>

</table>

<div class="pagination">

<?php if($halaman > 1){ ?>

<a href="?halaman=<?= $halaman-1 ?>&cari=<?= $cari ?>">
    &laquo; Previous
</a>

<?php } ?>

<?php
for($i=1;$i<=$totalHalaman;$i++){
?>

<a href="?halaman=<?= $i ?>&cari=<?= $cari ?>">
    <?= $i ?>
</a>

<?php } ?>

<?php if($halaman < $totalHalaman){ ?>

<a href="?halaman=<?= $halaman+1 ?>&cari=<?= $cari ?>">
    Next &raquo;
</a>

<?php } ?>

</div>

</div>

<footer>
    <p>&copy; 2026 Sistem Informasi Produk | Pemrograman Web Dasar</p>
</footer>

</body>
</html>