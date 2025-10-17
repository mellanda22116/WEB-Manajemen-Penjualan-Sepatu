<?php
require_once 'config.php';
requireLogin();

$page_title = 'Dashboard - Toko Mellanda';
$active_page = 'dashboard';

// Get statistics
$query = "SELECT COUNT(*) as total FROM barang";
$total_barang = $conn->query($query)->fetch_assoc()['total'];

$query = "SELECT COUNT(*) as total FROM pembeli";
$total_pembeli = $conn->query($query)->fetch_assoc()['total'];

$query = "SELECT COUNT(*) as total FROM transaksi";
$total_transaksi = $conn->query($query)->fetch_assoc()['total'];

$query = "SELECT SUM(total_harga) as total FROM transaksi";
$total_pendapatan = $conn->query($query)->fetch_assoc()['total'] ?? 0;

// Best selling product
$query = "SELECT b.*, SUM(t.jumlah) as total_terjual 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          GROUP BY t.id_barang 
          ORDER BY total_terjual DESC 
          LIMIT 1";
$best_product = $conn->query($query)->fetch_assoc();

// Recent transactions
$query = "SELECT t.*, b.nama_barang, p.nama_pembeli 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
          ORDER BY t.created_at DESC 
          LIMIT 5";
$recent_transaksi = $conn->query($query);

// Low stock items
$query = "SELECT * FROM barang WHERE stok < 10 ORDER BY stok ASC LIMIT 5";
$low_stock = $conn->query($query);

// Sales trend data (last 7 days)
$sales_trend = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $query = "SELECT COUNT(*) as total, SUM(total_harga) as pendapatan FROM transaksi WHERE tanggal = '$date'";
    $result = $conn->query($query);
    $data = $result->fetch_assoc();
    
    $sales_trend[] = [
        'date' => date('d M', strtotime($date)),
        'total' => $data['total'] ?? 0,
        'pendapatan' => $data['pendapatan'] ?? 0
    ];
}

// Top 5 products
$query = "SELECT b.nama_barang, SUM(t.jumlah) as total_terjual, SUM(t.total_harga) as pendapatan 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          GROUP BY t.id_barang 
          ORDER BY pendapatan DESC 
          LIMIT 5";
$top_products = $conn->query($query);

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
    </div>
    <button class="btn btn-primary" onclick="printReport()">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
        </svg>
        Cetak Laporan
    </button>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="glass-card stat-card stat-blue">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
        </div>
        <h3 class="stat-title">Total Produk</h3>
        <p class="stat-value"><?php echo $total_barang; ?></p>
    </div>
    
    <div class="glass-card stat-card stat-purple">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
        <h3 class="stat-title">Total Pembeli</h3>
        <p class="stat-value"><?php echo $total_pembeli; ?></p>
    </div>
    
    <div class="glass-card stat-card stat-green">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                <polyline points="17 6 23 6 23 12"></polyline>
            </svg>
        </div>
        <h3 class="stat-title">Total Transaksi</h3>
        <p class="stat-value"><?php echo $total_transaksi; ?></p>
    </div>
    
    <div class="glass-card stat-card stat-yellow">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
        <h3 class="stat-title">Total Pendapatan</h3>
        <p class="stat-value"><?php echo formatRupiah($total_pendapatan); ?></p>
    </div>
</div>

<!-- Best Selling Product -->
<?php if ($best_product): ?>
<div class="glass-card">
    <h3 class="card-title">Produk Terlaris</h3>
    <div class="best-product">
        <div class="best-product-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
        </div>
        <div class="best-product-info">
            <h4><?php echo htmlspecialchars($best_product['nama_barang']); ?></h4>
            <p>Terjual: <?php echo $best_product['total_terjual']; ?> unit</p>
            <p class="text-muted">Harga: <?php echo formatRupiah($best_product['harga']); ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Charts Section -->
<div class="two-column-grid" style="margin-bottom: 32px;">
    <!-- Sales Trend Chart -->
    <div class="glass-card">
        <h3 class="card-title">Tren Penjualan (7 Hari Terakhir)</h3>
        <canvas id="salesChart" style="max-height: 300px;"></canvas>
    </div>
    
    <!-- Top Products Chart -->
    <div class="glass-card">
        <h3 class="card-title">Top 5 Produk Terlaris</h3>
        <canvas id="productsChart" style="max-height: 300px;"></canvas>
    </div>
</div>

<!-- Recent Transactions & Low Stock -->
<div class="two-column-grid">
    <!-- Recent Transactions -->
    <div class="glass-card">
        <h3 class="card-title">Transaksi Terbaru</h3>
        <div class="transaction-list">
            <?php if ($recent_transaksi->num_rows > 0): ?>
                <?php while ($row = $recent_transaksi->fetch_assoc()): ?>
                    <div class="transaction-item">
                        <div class="transaction-info">
                            <h4><?php echo htmlspecialchars($row['nama_barang']); ?></h4>
                            <p class="text-muted"><?php echo htmlspecialchars($row['nama_pembeli']); ?></p>
                        </div>
                        <div class="transaction-meta">
                            <span class="text-muted"><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></span>
                            <p class="transaction-amount"><?php echo formatRupiah($row['total_harga']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty-state">Belum ada transaksi</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="glass-card">
        <h3 class="card-title">Stok Menipis</h3>
        <div class="stock-list">
            <?php if ($low_stock->num_rows > 0): ?>
                <?php while ($row = $low_stock->fetch_assoc()): ?>
                    <div class="stock-item stock-warning">
                        <div class="stock-info">
                            <h4><?php echo htmlspecialchars($row['nama_barang']); ?></h4>
                            <p class="text-muted">ID: <?php echo htmlspecialchars($row['id_barang']); ?></p>
                        </div>
                        <div class="stock-count">
                            <span class="badge badge-warning">Sisa: <?php echo $row['stok']; ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty-state">Semua stok aman</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Sales Trend Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($sales_trend, 'date')); ?>,
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: <?php echo json_encode(array_column($sales_trend, 'pendapatan')); ?>,
                borderColor: '#B81019',
                backgroundColor: 'rgba(184, 16, 25, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#B81019',
                yAxisID: 'y'
            },
            {
                label: 'Jumlah Transaksi',
                data: <?php echo json_encode(array_column($sales_trend, 'total')); ?>,
                borderColor: '#60A5FA',
                backgroundColor: 'rgba(96, 165, 250, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#60A5FA',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                labels: {
                    color: 'rgba(255, 255, 255, 0.8)',
                    font: { size: 14 }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                padding: 12,
                titleFont: { size: 14 },
                bodyFont: { size: 13 },
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.datasetIndex === 0) {
                            label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        } else {
                            label += context.parsed.y;
                        }
                        return label;
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.7)',
                    font: { size: 12 }
                }
            },
            y: {
                type: 'linear',
                position: 'left',
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.7)',
                    font: { size: 12 },
                    callback: function(value) {
                        return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                    }
                }
            },
            y1: {
                type: 'linear',
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.7)',
                    font: { size: 12 }
                }
            }
        }
    }
});

// Top Products Chart
const productsCtx = document.getElementById('productsChart').getContext('2d');
const productsChart = new Chart(productsCtx, {
    type: 'bar',
    data: {
        labels: [
            <?php 
            $products_data = [];
            while ($p = $top_products->fetch_assoc()) {
                $products_data[] = $p;
                $nama = strlen($p['nama_barang']) > 15 ? substr($p['nama_barang'], 0, 15) . '...' : $p['nama_barang'];
                echo "'" . htmlspecialchars($nama) . "',";
            }
            ?>
        ],
        datasets: [
            {
                label: 'Jumlah Terjual',
                data: [<?php foreach ($products_data as $p) echo $p['total_terjual'] . ','; ?>],
                backgroundColor: 'rgba(96, 165, 250, 0.8)',
                borderColor: '#60A5FA',
                borderWidth: 2,
                borderRadius: 8
            },
            {
                label: 'Pendapatan (Rp)',
                data: [<?php foreach ($products_data as $p) echo $p['pendapatan'] . ','; ?>],
                backgroundColor: 'rgba(184, 16, 25, 0.8)',
                borderColor: '#B81019',
                borderWidth: 2,
                borderRadius: 8
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                labels: {
                    color: 'rgba(255, 255, 255, 0.8)',
                    font: { size: 14 }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                padding: 12,
                titleFont: { size: 14 },
                bodyFont: { size: 13 },
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.datasetIndex === 1) {
                            label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        } else {
                            label += context.parsed.y;
                        }
                        return label;
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.7)',
                    font: { size: 11 }
                }
            },
            y: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                },
                ticks: {
                    color: 'rgba(255, 255, 255, 0.7)',
                    font: { size: 12 }
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
