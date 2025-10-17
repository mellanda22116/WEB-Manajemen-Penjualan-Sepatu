<?php
require_once 'config.php';
requireLogin();

$page_title = 'Notifikasi - Toko Mellanda';
$active_page = 'notifications';

// Get all notifications
$notifications = [];

// 1. Low stock notifications
$query = "SELECT * FROM barang WHERE stok < 10 ORDER BY stok ASC";
$low_stock_items = $conn->query($query);
while ($item = $low_stock_items->fetch_assoc()) {
    $notifications[] = [
        'type' => 'warning',
        'icon' => 'alert-triangle',
        'title' => 'Stok Menipis',
        'message' => $item['nama_barang'] . ' hanya tersisa ' . $item['stok'] . ' unit',
        'time' => 'Sekarang',
        'link' => 'barang.php'
    ];
}

// 2. Recent transactions (today)
$today = date('Y-m-d');
$query = "SELECT t.*, b.nama_barang, p.nama_pembeli 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
          WHERE t.tanggal = '$today' 
          ORDER BY t.created_at DESC 
          LIMIT 5";
$recent_transactions = $conn->query($query);
while ($trx = $recent_transactions->fetch_assoc()) {
    $time_diff = time() - strtotime($trx['created_at']);
    $time_str = $time_diff < 3600 ? floor($time_diff / 60) . ' menit lalu' : floor($time_diff / 3600) . ' jam lalu';
    
    $notifications[] = [
        'type' => 'success',
        'icon' => 'shopping-cart',
        'title' => 'Transaksi Baru',
        'message' => $trx['nama_pembeli'] . ' membeli ' . $trx['nama_barang'] . ' (' . $trx['jumlah'] . ' unit)',
        'time' => $time_str,
        'link' => 'transaksi.php'
    ];
}

// 3. New customers (last 24 hours)
$yesterday = date('Y-m-d H:i:s', strtotime('-24 hours'));
$query = "SELECT * FROM pembeli WHERE created_at > '$yesterday' ORDER BY created_at DESC LIMIT 3";
$new_customers = $conn->query($query);
while ($customer = $new_customers->fetch_assoc()) {
    $time_diff = time() - strtotime($customer['created_at']);
    $time_str = $time_diff < 3600 ? floor($time_diff / 60) . ' menit lalu' : floor($time_diff / 3600) . ' jam lalu';
    
    $notifications[] = [
        'type' => 'info',
        'icon' => 'user-plus',
        'title' => 'Pembeli Baru',
        'message' => $customer['nama_pembeli'] . ' telah terdaftar',
        'time' => $time_str,
        'link' => 'pembeli.php'
    ];
}

// Sort by type priority: warning > success > info
usort($notifications, function($a, $b) {
    $priority = ['warning' => 1, 'success' => 2, 'info' => 3];
    return $priority[$a['type']] - $priority[$b['type']];
});

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Notifikasi</h1>
        <p class="page-subtitle">Pantau aktivitas terbaru toko Anda</p>
    </div>
    <?php if (count($notifications) > 0): ?>
        <button class="btn btn-secondary" onclick="markAllRead()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            Tandai Semua Dibaca
        </button>
    <?php endif; ?>
</div>

<!-- Notifications List -->
<div class="notifications-container">
    <?php if (count($notifications) > 0): ?>
        <?php foreach ($notifications as $notif): ?>
            <a href="<?php echo $notif['link']; ?>" class="notification-card glass-card notification-<?php echo $notif['type']; ?>">
                <div class="notification-icon">
                    <?php if ($notif['icon'] == 'alert-triangle'): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    <?php elseif ($notif['icon'] == 'shopping-cart'): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    <?php elseif ($notif['icon'] == 'user-plus'): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                    <?php endif; ?>
                </div>
                <div class="notification-content">
                    <div class="notification-header">
                        <h4><?php echo htmlspecialchars($notif['title']); ?></h4>
                        <span class="notification-time"><?php echo htmlspecialchars($notif['time']); ?></span>
                    </div>
                    <p><?php echo htmlspecialchars($notif['message']); ?></p>
                </div>
                <div class="notification-arrow">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="glass-card empty-notifications">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity: 0.3; margin-bottom: 20px;">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <h3>Tidak Ada Notifikasi</h3>
            <p>Semua transaksi dan aktivitas akan muncul di sini</p>
        </div>
    <?php endif; ?>
</div>

<script>
function markAllRead() {
    // Animate all notifications fading out
    const cards = document.querySelectorAll('.notification-card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '0';
            card.style.transform = 'translateX(20px)';
        }, index * 50);
    });
    
    setTimeout(() => {
        location.reload();
    }, 500);
}
</script>

<style>
.notifications-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.notification-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 24px;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.notification-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    transition: all 0.3s ease;
}

.notification-card:hover {
    transform: translateX(4px);
    background: rgba(255, 255, 255, 0.15);
}

.notification-warning::before {
    background: linear-gradient(180deg, #facc15, #eab308);
}

.notification-success::before {
    background: linear-gradient(180deg, #4ade80, #22c55e);
}

.notification-info::before {
    background: linear-gradient(180deg, #60a5fa, #3b82f6);
}

.notification-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notification-warning .notification-icon {
    background: rgba(234, 179, 8, 0.2);
    border: 1px solid rgba(234, 179, 8, 0.3);
    color: #facc15;
}

.notification-success .notification-icon {
    background: rgba(34, 197, 94, 0.2);
    border: 1px solid rgba(34, 197, 94, 0.3);
    color: #4ade80;
}

.notification-info .notification-icon {
    background: rgba(59, 130, 246, 0.2);
    border: 1px solid rgba(59, 130, 246, 0.3);
    color: #60a5fa;
}

.notification-content {
    flex: 1;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.notification-header h4 {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
}

.notification-time {
    font-size: 14px;
    color: var(--text-muted);
}

.notification-content p {
    font-size: 16px;
    color: var(--text-secondary);
    line-height: 1.5;
}

.notification-arrow {
    color: var(--text-muted);
    flex-shrink: 0;
}

.empty-notifications {
    text-align: center;
    padding: 80px 40px;
}

.empty-notifications h3 {
    font-size: 24px;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.empty-notifications p {
    font-size: 16px;
    color: var(--text-secondary);
}

@media (max-width: 768px) {
    .notification-card {
        padding: 20px;
        gap: 16px;
    }
    
    .notification-icon {
        width: 48px;
        height: 48px;
    }
    
    .notification-header h4 {
        font-size: 16px;
    }
    
    .notification-content p {
        font-size: 14px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
