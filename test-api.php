<?php
/**
 * API Test & Troubleshooting Script
 */

header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Test PHP</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 900px; }
        .test-box { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .status-ok { color: green; } .status-error { color: red; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; max-height: 300px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">🔧 API Test & Troubleshoot</h1>
        
        <!-- PHP Info -->
        <div class="test-box">
            <h3>PHP Environment</h3>
            <table class="table table-sm">
                <tr>
                    <td><strong>PHP Version:</strong></td>
                    <td><?php echo phpversion(); ?></td>
                </tr>
                <tr>
                    <td><strong>Web Server:</strong></td>
                    <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
                </tr>
                <tr>
                    <td><strong>Current Directory:</strong></td>
                    <td><?php echo getcwd(); ?></td>
                </tr>
                <tr>
                    <td><strong>Script Location:</strong></td>
                    <td><?php echo __FILE__; ?></td>
                </tr>
            </table>
        </div>
        
        <!-- File Check -->
        <div class="test-box">
            <h3>File Existence Check</h3>
            <table class="table table-sm">
                <?php
                    $files = [
                        'api/config.php',
                        'api/auth.php',
                        'api/jurusan.php',
                        'api/kategori.php',
                        'api/alat.php',
                        'api/peminjaman.php',
                        'database/database_peminjaman_alat.sql'
                    ];
                    
                    foreach ($files as $file) {
                        $exists = file_exists($file);
                        $status = $exists ? '<span class="status-ok">✓ EXISTS</span>' : '<span class="status-error">✗ MISSING</span>';
                        echo "<tr><td>$file</td><td>$status</td></tr>";
                    }
                ?>
            </table>
        </div>
        
        <!-- Database Connection Test -->
        <div class="test-box">
            <h3>Database Connection Test</h3>
            <?php
                // Include config
                if (file_exists('api/config.php')) {
                    // Suppress error output to test properly
                    ob_start();
                    $test_conn = @new mysqli('localhost', 'root', '', 'peminjaman_alat');
                    ob_end_clean();
                    
                    if ($test_conn->connect_error) {
                        echo '<div class="alert alert-danger">
                                <strong>✗ Connection Failed</strong><br>
                                Error: ' . $test_conn->connect_error . '<br>
                                <small>Check:<ul>
                                    <li>MySQL Server running</li>
                                    <li>Database "peminjaman_alat" exists</li>
                                    <li>Credentials correct (root / no password)</li>
                                </ul></small>
                            </div>';
                    } else {
                        echo '<div class="alert alert-success">
                                <strong>✓ Connected to MySQL</strong><br>
                                Database: peminjaman_alat
                            </div>';
                        
                        // Show table stats
                        $tables = [
                            'jurusan' => 'SELECT COUNT(*) as cnt FROM jurusan',
                            'kategori_alat' => 'SELECT COUNT(*) as cnt FROM kategori_alat',
                            'alat' => 'SELECT COUNT(*) as cnt FROM alat',
                            'user' => 'SELECT COUNT(*) as cnt FROM user',
                            'peminjaman' => 'SELECT COUNT(*) as cnt FROM peminjaman'
                        ];
                        
                        echo '<table class="table table-sm"><thead><tr><th>Table</th><th>Records</th></tr></thead><tbody>';
                        
                        foreach ($tables as $table => $query) {
                            $result = @$test_conn->query($query);
                            if ($result) {
                                $row = $result->fetch_assoc();
                                $cnt = $row['cnt'];
                                echo "<tr><td>$table</td><td>$cnt</td></tr>";
                            } else {
                                echo "<tr><td>$table</td><td><span class='status-error'>Error</span></td></tr>";
                            }
                        }
                        
                        echo '</tbody></table>';
                        
                        $test_conn->close();
                    }
                } else {
                    echo '<div class="alert alert-danger">Config file not found!</div>';
                }
            ?>
        </div>
        
        <!-- Session Test -->
        <div class="test-box">
            <h3>Session Test</h3>
            <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                echo '<p>Session ID: ' . session_id() . '</p>';
                echo '<p>Session Status: ' . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . '</p>';
                echo '<p>Session Folder: ' . session_save_path() . '</p>';
                
                // Test set session
                $_SESSION['test'] = 'test_value';
                echo '<p class="text-success">✓ Session writable</p>';
            ?>
        </div>
        
        <!-- API Endpoint Test -->
        <div class="test-box">
            <h3>API Endpoint Test</h3>
            
            <h5>Test Auth API:</h5>
            <?php
                ob_start();
                include 'api/auth.php?action=list';
                $output = ob_get_clean();
                
                if (!empty($output)) {
                    echo '<pre>' . htmlspecialchars($output) . '</pre>';
                } else {
                    echo '<div class="alert alert-warning">No output. This is expected for POST endpoint.</div>';
                }
            ?>
            
            <h5 class="mt-3">Direct Test (Jurusan):</h5>
            <?php
                if (file_exists('api/config.php')) {
                    require_once 'api/config.php';
                    
                    $sql = "SELECT id, nama, kode FROM jurusan LIMIT 5";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0) {
                        echo '<div class="alert alert-success">✓ Jurusan data retrieved</div>';
                        echo '<pre>';
                        while ($row = $result->fetch_assoc()) {
                            echo json_encode($row) . "\n";
                        }
                        echo '</pre>';
                    } else {
                        echo '<div class="alert alert-warning">No jurusan found. Check database.</div>';
                    }
                }
            ?>
        </div>
        
        <!-- Tips -->
        <div class="test-box">
            <h3>✅ All Tests Passed?</h3>
            <p>If all checks above are green, then:</p>
            <ol>
                <li>Open <code>http://localhost/ukk-alat/test-login.html</code></li>
                <li>Fill in login form with: <code>admin@smkn8.sch.id / admin123</code></li>
                <li>Click "Test Login" button</li>
                <li>Check response in output area</li>
            </ol>
        </div>
        
        <!-- Troubleshoot -->
        <div class="test-box">
            <h3>🔍 Troubleshoot</h3>
            <ul>
                <li><strong>If files missing:</strong> Copy files from project to correct folder</li>
                <li><strong>If DB error:</strong> Run: <code>mysql -u root -p < database/database_peminjaman_alat.sql</code></li>
                <li><strong>If session error:</strong> Check PHP session folder permissions</li>
                <li><strong>If API error:</strong> Open browser F12 and check Network tab for request/response</li>
            </ul>
        </div>
    </div>
</body>
</html>
