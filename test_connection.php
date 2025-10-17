<?php
/**
 * Test Database Connection
 * Akses: http://localhost/toko_mellanda/test_connection.php
 */

// Database config
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'toko_mellanda');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Connection - Toko Mellanda</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .test-item {
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            border-left: 4px solid #ddd;
            background: #f8f9fa;
        }
        
        .test-item.success {
            background: #d4edda;
            border-left-color: #28a745;
        }
        
        .test-item.error {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        
        .test-item.warning {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        
        .test-title {
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .test-message {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }
        
        .icon {
            width: 24px;
            height: 24px;
        }
        
        .details {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-family: monospace;
            font-size: 13px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .badge.success {
            background: #28a745;
            color: white;
        }
        
        .badge.error {
            background: #dc3545;
            color: white;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            color: #666;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Test Koneksi Database</h1>
        <p class="subtitle">Memeriksa konfigurasi dan koneksi database Toko Mellanda</p>
        
        <?php
        $allPassed = true;
        
        // Test 1: PHP Version
        $phpVersion = phpversion();
        $phpOk = version_compare($phpVersion, '7.4.0', '>=');
        if (!$phpOk) $allPassed = false;
        ?>
        
        <div class="test-item <?php echo $phpOk ? 'success' : 'error'; ?>">
            <div class="test-title">
                <?php echo $phpOk ? '✅' : '❌'; ?> PHP Version Check
                <span class="badge <?php echo $phpOk ? 'success' : 'error'; ?>">
                    <?php echo $phpVersion; ?>
                </span>
            </div>
            <div class="test-message">
                <?php 
                if ($phpOk) {
                    echo "PHP version memenuhi requirement (>= 7.4.0)";
                } else {
                    echo "⚠️ PHP version terlalu lama! Minimal PHP 7.4.0 diperlukan.";
                }
                ?>
            </div>
        </div>
        
        <?php
        // Test 2: MySQL Extension
        $mysqlOk = extension_loaded('mysqli');
        if (!$mysqlOk) $allPassed = false;
        ?>
        
        <div class="test-item <?php echo $mysqlOk ? 'success' : 'error'; ?>">
            <div class="test-title">
                <?php echo $mysqlOk ? '✅' : '❌'; ?> MySQLi Extension
            </div>
            <div class="test-message">
                <?php 
                if ($mysqlOk) {
                    echo "MySQLi extension terinstall dan aktif";
                } else {
                    echo "⚠️ MySQLi extension tidak ditemukan! Install MySQLi terlebih dahulu.";
                }
                ?>
            </div>
        </div>
        
        <?php
        // Test 3: Database Connection
        $conn = null;
        $connOk = false;
        $connMessage = '';
        
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                throw new Exception($conn->connect_error);
            }
            
            $connOk = true;
            $connMessage = "Koneksi ke database berhasil!";
        } catch (Exception $e) {
            $connOk = false;
            $connMessage = "Gagal koneksi: " . $e->getMessage();
            $allPassed = false;
        }
        ?>
        
        <div class="test-item <?php echo $connOk ? 'success' : 'error'; ?>">
            <div class="test-title">
                <?php echo $connOk ? '✅' : '❌'; ?> Database Connection
            </div>
            <div class="test-message">
                <?php echo $connMessage; ?>
            </div>
            <div class="details">
                Host: <?php echo DB_HOST; ?><br>
                User: <?php echo DB_USER; ?><br>
                Database: <?php echo DB_NAME; ?><br>
                Password: <?php echo DB_PASS ? '***' : '(empty)'; ?>
            </div>
        </div>
        
        <?php
        // Test 4: Tables Check
        if ($connOk && $conn) {
            $requiredTables = ['users', 'barang', 'pembeli', 'transaksi'];
            $foundTables = [];
            $missingTables = [];
            
            foreach ($requiredTables as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                if ($result && $result->num_rows > 0) {
                    $foundTables[] = $table;
                } else {
                    $missingTables[] = $table;
                }
            }
            
            $tablesOk = count($missingTables) == 0;
            if (!$tablesOk) $allPassed = false;
        ?>
        
        <div class="test-item <?php echo $tablesOk ? 'success' : 'error'; ?>">
            <div class="test-title">
                <?php echo $tablesOk ? '✅' : '❌'; ?> Database Tables
                <span class="badge <?php echo $tablesOk ? 'success' : 'error'; ?>">
                    <?php echo count($foundTables); ?>/4
                </span>
            </div>
            <div class="test-message">
                <?php 
                if ($tablesOk) {
                    echo "Semua tabel database ditemukan!";
                } else {
                    echo "⚠️ Beberapa tabel tidak ditemukan!";
                }
                ?>
            </div>
            <div class="details">
                ✓ Found: <?php echo implode(', ', $foundTables); ?><br>
                <?php if (count($missingTables) > 0): ?>
                ✗ Missing: <?php echo implode(', ', $missingTables); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <?php
            // Test 5: Sample Data Check
            $dataCheck = [];
            
            $result = $conn->query("SELECT COUNT(*) as count FROM users");
            $dataCheck['users'] = $result ? $result->fetch_assoc()['count'] : 0;
            
            $result = $conn->query("SELECT COUNT(*) as count FROM barang");
            $dataCheck['barang'] = $result ? $result->fetch_assoc()['count'] : 0;
            
            $result = $conn->query("SELECT COUNT(*) as count FROM pembeli");
            $dataCheck['pembeli'] = $result ? $result->fetch_assoc()['count'] : 0;
            
            $result = $conn->query("SELECT COUNT(*) as count FROM transaksi");
            $dataCheck['transaksi'] = $result ? $result->fetch_assoc()['count'] : 0;
            
            $hasData = $dataCheck['users'] > 0;
        ?>
        
        <div class="test-item <?php echo $hasData ? 'success' : 'warning'; ?>">
            <div class="test-title">
                <?php echo $hasData ? '✅' : '⚠️'; ?> Sample Data
            </div>
            <div class="test-message">
                <?php 
                if ($hasData) {
                    echo "Database sudah berisi data";
                } else {
                    echo "Database kosong - silakan import sample data";
                }
                ?>
            </div>
            <div class="details">
                Users: <?php echo $dataCheck['users']; ?> records<br>
                Barang: <?php echo $dataCheck['barang']; ?> records<br>
                Pembeli: <?php echo $dataCheck['pembeli']; ?> records<br>
                Transaksi: <?php echo $dataCheck['transaksi']; ?> records
            </div>
        </div>
        
        <?php
        }
        ?>
        
        <!-- Final Result -->
        <div class="test-item <?php echo $allPassed ? 'success' : 'error'; ?>" style="margin-top: 30px; border-width: 3px;">
            <div class="test-title" style="font-size: 20px;">
                <?php echo $allPassed ? '🎉' : '❌'; ?> Final Result
            </div>
            <div class="test-message" style="font-size: 16px;">
                <?php 
                if ($allPassed) {
                    echo "Semua test PASSED! Aplikasi siap digunakan. 🚀";
                } else {
                    echo "Beberapa test FAILED! Silakan perbaiki error di atas. ⚠️";
                }
                ?>
            </div>
        </div>
        
        <div class="footer">
            <?php if ($allPassed): ?>
                <a href="login.php" class="btn">🎯 Lanjut ke Login</a>
                <br><br>
            <?php endif; ?>
            <p>
                <strong>Toko Mellanda</strong> v2.0.0<br>
                <small>Sistem Penjualan Sepatu Modern</small>
            </p>
        </div>
    </div>
</body>
</html>

<?php
if ($conn) {
    $conn->close();
}
?>
