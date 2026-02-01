<?php
session_start();

// Proteksi halaman
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login-simple.php');
    exit;
}

// Hanya petugas yang boleh
if ($_SESSION['role'] !== 'petugas') {
    header('Location: dashboard.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login-simple.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Petugas Dashboard - Sistem Peminjaman Alat</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; }
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .header h1 { margin: 0; }
        .header p { margin: 10px 0 0 0; }
        .card { margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-logout {
            float: right;
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            font-size: 14px;
        }
        .btn-logout:hover {
            background: #c82333;
            text-decoration: none;
            color: white;
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .welcome {
            background: #fff4e6;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #f5576c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👨‍🔧 Petugas Dashboard</h1>
            <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
            <a href="?logout=1" class="btn-logout">Logout</a>
        </div>
        
        <div class="welcome">
            <h5>✓ Anda berhasil login sebagai PETUGAS</h5>
            <p>Kelola inventory alat dan proses peminjaman dari sini.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h2>📦</h2>
                        <h5>Stok Alat</h5>
                        <p class="card-text">Kelola stok inventory</p>
                        <a href="#" class="btn btn-warning btn-sm">Manage</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h2>📋</h2>
                        <h5>Peminjaman</h5>
                        <p class="card-text">Proses peminjaman alat</p>
                        <a href="#" class="btn btn-warning btn-sm">Process</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h2>↩️</h2>
                        <h5>Pengembalian</h5>
                        <p class="card-text">Catat pengembalian alat</p>
                        <a href="#" class="btn btn-warning btn-sm">Record</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h2>📊</h2>
                        <h5>Laporan</h5>
                        <p class="card-text">Lihat laporan inventori</p>
                        <a href="#" class="btn btn-warning btn-sm">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-box">
            <h5>📊 System Information</h5>
            <p><strong>Status:</strong> <span style="color: green;">✓ Online</span></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        </div>
    </div>
</body>
</html>
