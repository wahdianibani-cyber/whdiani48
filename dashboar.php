<?php
session_start();

// PROTEKSI HALAMAN
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Glow Salon</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #1e1e1e; color: #f0f0f0; margin: 0; display: flex; }
        .sidebar { width: 250px; background-color: #2a2a2a; padding: 20px; height: 100vh; position: fixed; box-shadow: 2px 0 10px rgba(0,0,0,0.5); }
        .sidebar h2 { color: #e6a7b1; margin-bottom: 30px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li a { display: block; padding: 10px 0; color: #f0f0f0; text-decoration: none; transition: color 0.2s; }
        .sidebar li a:hover, .sidebar .active a { color: #e6a7b1; font-weight: bold; }
        .content { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }
        .logout-btn { color: #ff6b6b; margin-top: 50px; display: block; text-decoration: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Glow</h2>
        <p style="color: #ccc; font-size: 0.9em; margin-bottom: 20px;">Halo, <?php echo $username; ?></p>
        <ul>
            <li class="active"><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="#">Pemesanan</a></li>
            <li><a href="#">Pelanggan</a></li>
            <li><a href="layanan_harga.php">Layanan & Harga</a></li> 
            <li><a href="#">Pengaturan</a></li>
        </ul>
        <a href="logout.php" class="logout-btn">Logout</a>
        <a href="index.html" class="logout-btn" style="color:#f0f0f0; margin-top:10px;">Kembali ke Beranda</a>
    </div>

    <div class="content">
        <h1>Dashboard Admin Utama</h1>
        <p>Silakan pilih menu di samping kiri untuk mengelola sistem.</p>
    </div>
</body>
</html>