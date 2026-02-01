<?php
// SUPER SIMPLE LOGIN - No databases, no sessions, just straight login

// Start session
session_start();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Simple user database (hardcoded)
    $users = [
        'admin@alat.com' => ['password' => 'password', 'role' => 'admin', 'name' => 'Admin'],
        'petugas@alat.com' => ['password' => 'password', 'role' => 'petugas', 'name' => 'Petugas'],
        'siswa1@alat.com' => ['password' => 'password', 'role' => 'siswa', 'name' => 'Siswa 1'],
        'siswa2@alat.com' => ['password' => 'password', 'role' => 'siswa', 'name' => 'Siswa 2'],
    ];
    
    // Check login
    if (isset($users[$email]) && $users[$email]['password'] === $password) {
        // Login success - set session
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $users[$email]['role'];
        $_SESSION['name'] = $users[$email]['name'];
        
        // Redirect based on role
        if ($users[$email]['role'] === 'admin') {
            header('Location: admin-dashboard.php');
        } elseif ($users[$email]['role'] === 'petugas') {
            header('Location: petugas-dashboard.php');
        } else {
            header('Location: siswa-dashboard.php');
        }
        exit;
    } else {
        $error = 'Email atau password salah!';
    }
}

// Check if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Peminjaman Alat</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .login-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        h1 {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.3);
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }
        button:active {
            transform: translateY(0);
        }
        .error {
            background: #ffeeee;
            color: #cc0000;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ffcccc;
        }
        .success {
            background: #eeffee;
            color: #00cc00;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        .info h5 {
            margin-top: 0;
            font-weight: bold;
            color: #333;
        }
        .info p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>🔐 Login</h1>
        
        <?php if (isset($error)): ?>
            <div class="error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="admin@alat.com" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="password" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="info">
            <h5>📝 Test Credentials:</h5>
            <p><strong>Admin:</strong> admin@alat.com</p>
            <p><strong>Petugas:</strong> petugas@alat.com</p>
            <p><strong>Siswa 1:</strong> siswa1@alat.com</p>
            <p><strong>Siswa 2:</strong> siswa2@alat.com</p>
            <p style="margin-top: 10px; border-top: 1px solid #ddd; padding-top: 10px;">
                <strong>Password untuk semua:</strong> password
            </p>
        </div>
    </div>
</body>
</html>
