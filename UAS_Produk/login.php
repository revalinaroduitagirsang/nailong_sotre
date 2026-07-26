<?php
session_start();

if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <h1>Sistem Informasi Produk</h1>
        <p>Silakan login untuk melanjutkan</p>

        <form action="cek_login.php" method="POST">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn btn-tambah" style="width:100%;">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>