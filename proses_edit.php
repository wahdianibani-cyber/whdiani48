<?php
session_start();
// PROTEKSI HALAMAN
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "Tidak ada aksi yang dilakukan.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($action === 'edit' && $service_id !== null) {
        // SIMULASI: Di sini seharusnya ada query SELECT ke database
        // Lalu akan menampilkan form untuk edit nama dan harga
        $message = "Anda sedang mengedit Layanan dengan ID: " . htmlspecialchars($service_id);
        $message .= "<br>Di aplikasi nyata, data layanan akan diambil dari MySQL dan ditampilkan di form.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Edit - Glow Salon</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #1e1e1e; color: #f0f0f0; padding: 40px; }
        .container { background: #383838; padding: 30px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Status Proses</h1>
        <p><?php echo $message; ?></p>
        <p><a href="layanan_harga.php" style="color:#e6a7b1;">Kembali ke Manajemen Layanan</a></p>
    </div>
</body>
</html>