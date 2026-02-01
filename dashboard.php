<?php
session_start();

// Proteksi halaman
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login-simple.php');
    exit;
}

// Redirect berdasarkan role
if ($_SESSION['role'] === 'admin') {
    header('Location: admin-dashboard.php');
    exit;
} elseif ($_SESSION['role'] === 'petugas') {
    header('Location: petugas-dashboard.php');
    exit;
} else {
    header('Location: siswa-dashboard.php');
    exit;
}
?>
