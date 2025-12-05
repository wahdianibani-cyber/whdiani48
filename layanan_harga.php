<?php
session_start();
// PROTEKSI HALAMAN
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// === SIMULASI DATA LAYANAN (sebagai pengganti MySQL) ===
$services = [
    1 => [
        'name' => 'Hairstyle & Coloring',
        'price' => 350000,
        'description' => 'Gaya rambut dan pewarnaan eksklusif.'
    ],
    2 => [
        'name' => 'Makeup & Bridal',
        'price' => 1500000,
        'description' => 'Riasan pengantin premium untuk hari spesial.'
    ],
    3 => [
        'name' => 'Body Treatment & Spa',
        'price' => 400000,
        'description' => 'Perawatan tubuh dan spa relaksasi.'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan & Harga - Glow Salon</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #1e1e1e; color: #f0f0f0; margin: 0; display: flex; }
        .sidebar { width: 250px; background-color: #2a2a2a; padding: 20px; height: 100vh; position: fixed; }
        .sidebar h2 { color: #e6a7b1; margin-bottom: 30px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li a { display: block; padding: 10px 0; color: #f0f0f0; text-decoration: none; transition: color 0.2s; }
        .sidebar .active-link a { color: #e6a7b1; font-weight: bold; }
        .content { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }
        .service-list li { margin-bottom: 15px; }
        .edit-btn { background-color: #e6a7b1; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-left: 10px; }
        .edit-btn:hover { background-color: #d89aa3; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Glow</h2>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="#">Pemesanan</a></li>
            <li><a href="#">Pelanggan</a></li>
            <li class="active-link"><a href="layanan_harga.php">Layanan & Harga</a></li> 
            <li><a href="#">Pengaturan</a></li>
        </ul>
        <a href="logout.php">Logout</a>
        <a href="index.html">Kembali ke Beranda</a>
    </div>

    <div class="content">
        <h1>Layanan & Harga</h1>
        
        <h2>Manajemen Layanan & Harga</h2>
        <p>Edit deskripsi, fitur, dan harga dari setiap layanan. (Simulasi)</p>
        
        <ul class="service-list">
            <?php foreach ($services as $id => $service): ?>
                <li>
                    <?php echo $service['name']; ?>: Rp. <?php echo number_format($service['price'], 0, ',', '.'); ?>
                    
                    <form action="proses_edit.php" method="POST" style="display:inline;">
                        <input type="hidden" name="service_id" value="<?php echo $id; ?>">
                        <button type="submit" name="action" value="edit" class="edit-btn">Edit</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>