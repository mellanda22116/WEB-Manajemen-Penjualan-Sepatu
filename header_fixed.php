<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Toko Mellanda'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <div class="liquid-glass-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    
    <!-- Sidebar -->
    <div class="pill-sidebar">
        <div class="sidebar-pill">
            <!-- Notification -->
            <div class="notification-wrapper">
                <a href="javascript:void(0)" class="sidebar-item" id="notificationBtn" onclick="toggleNotifications(event)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <?php
                    // Count unread notifications
                    $notif_count = 0;
                    
                    // Count low stock items
                    $low_stock_query = "SELECT COUNT(*) as count FROM barang WHERE stok < 10";
                    $result = $conn->query($low_stock_query);
                    if ($result) {
                        $notif_count += $result->fetch_assoc()['count'];
                    }
                    
                    // Count today's transactions
                    $today = date('Y-m-d');
                    $today_trx_query = "SELECT COUNT(*) as count FROM transaksi WHERE tanggal = '$today'";
                    $result = $conn->query($today_trx_query);
                    if ($result) {
                        $notif_count += $result->fetch_assoc()['count'];
                    }
                    
                    if ($notif_count > 0):
                    ?>
                    <span class="notification-badge"><?php echo $notif_count > 9 ? '9+' : $notif_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="sidebar-separator"></div>
            
            <!-- Dashboard -->
            <a href="dashboard.php" class="sidebar-item <?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </a>
            
            <!-- Barang -->
            <a href="barang.php" class="sidebar-item <?php echo ($active_page == 'barang') ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
            </a>
            
            <!-- Pembeli -->
            <a href="pembeli.php" class="sidebar-item <?php echo ($active_page == 'pembeli') ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </a>
            
            <!-- Transaksi -->
            <a href="transaksi.php" class="sidebar-item <?php echo ($active_page == 'transaksi') ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </a>
            
            <div class="sidebar-separator"></div>
            
            <!-- Logout -->
            <a href="logout.php" class="sidebar-item" onclick="return confirm('Yakin ingin keluar?')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
    </div>
    
    <!-- Notification Backdrop -->
    <div class="notification-backdrop" id="notificationBackdrop" onclick="closeNotifications()"></div>
    
    <!-- Notification Panel -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-dropdown-header">
            <h3>Notifikasi</h3>
            <button class="notification-close-btn" onclick="closeNotifications()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="notification-dropdown-content">
            <?php
            // Get quick notifications
            $quick_notifs = [];
            
            // Low stock (top 3)
            $query = "SELECT * FROM barang WHERE stok < 10 ORDER BY stok ASC LIMIT 3";
            $low_stock = $conn->query($query);
            if ($low_stock) {
                while ($item = $low_stock->fetch_assoc()) {
                    $quick_notifs[] = [
                        'type' => 'warning',
                        'message' => $item['nama_barang'] . ' hanya tersisa ' . $item['stok'] . ' unit',
                        'time' => 'Sekarang'
                    ];
                }
            }
            
            // Recent transactions (top 2)
            $query = "SELECT t.*, b.nama_barang, p.nama_pembeli 
                      FROM transaksi t 
                      JOIN barang b ON t.id_barang = b.id_barang 
                      JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
                      WHERE t.tanggal = '$today' 
                      ORDER BY t.created_at DESC 
                      LIMIT 2";
            $recent_trx = $conn->query($query);
            if ($recent_trx) {
                while ($trx = $recent_trx->fetch_assoc()) {
                    $time_diff = time() - strtotime($trx['created_at']);
                    $time_str = $time_diff < 3600 ? floor($time_diff / 60) . ' menit lalu' : floor($time_diff / 3600) . ' jam lalu';
                    
                    $quick_notifs[] = [
                        'type' => 'success',
                        'message' => $trx['nama_pembeli'] . ' membeli ' . $trx['nama_barang'],
                        'time' => $time_str
                    ];
                }
            }
            
            if (count($quick_notifs) > 0):
                foreach (array_slice($quick_notifs, 0, 5) as $notif):
            ?>
                <div class="notification-dropdown-item notification-<?php echo $notif['type']; ?>">
                    <div class="notification-icon-wrapper">
                        <?php if ($notif['type'] == 'warning'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        <?php elseif ($notif['type'] == 'success'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        <?php else: ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div style="flex: 1;">
                        <p style="font-size: 15px; line-height: 1.5; margin-bottom: 4px;"><?php echo htmlspecialchars($notif['message']); ?></p>
                        <span class="notification-time-small"><?php echo htmlspecialchars($notif['time']); ?></span>
                    </div>
                </div>
            <?php 
                endforeach;
            else:
            ?>
                <div class="notification-dropdown-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity: 0.3;">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <p>Tidak ada notifikasi baru</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
