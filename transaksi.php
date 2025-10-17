<?php
require_once 'config.php';
requireLogin();

$page_title = 'Data Transaksi - Toko Mellanda';
$active_page = 'transaksi';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $id_transaksi = generateId('TRX', 'transaksi', 'id_transaksi');
        $id_barang = sanitize($_POST['id_barang']);
        $id_pembeli = sanitize($_POST['id_pembeli']);
        $jumlah = intval($_POST['jumlah']);
        $tanggal = sanitize($_POST['tanggal']);
        
        // Get harga barang
        $query = "SELECT harga, stok FROM barang WHERE id_barang = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $id_barang);
        $stmt->execute();
        $result = $stmt->get_result();
        $barang = $result->fetch_assoc();
        
        if (!$barang) {
            header('Location: transaksi.php?error=barang_not_found');
            exit;
        }
        
        if ($barang['stok'] < $jumlah) {
            header('Location: transaksi.php?error=insufficient_stock');
            exit;
        }
        
        $total_harga = $barang['harga'] * $jumlah;
        
        // Insert transaksi
        $query = "INSERT INTO transaksi (id_transaksi, id_barang, id_pembeli, jumlah, total_harga, tanggal) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssids", $id_transaksi, $id_barang, $id_pembeli, $jumlah, $total_harga, $tanggal);
        
        if ($stmt->execute()) {
            // Update stok barang
            $new_stok = $barang['stok'] - $jumlah;
            $query = "UPDATE barang SET stok = ? WHERE id_barang = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("is", $new_stok, $id_barang);
            $stmt->execute();
            
            header('Location: transaksi.php?success=add');
            exit;
        }
    }
    elseif ($action == 'delete') {
        $id_transaksi = sanitize($_POST['id_transaksi']);
        
        // Get transaksi data untuk kembalikan stok
        $query = "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $id_transaksi);
        $stmt->execute();
        $result = $stmt->get_result();
        $transaksi = $result->fetch_assoc();
        
        if ($transaksi) {
            // Kembalikan stok
            $query = "UPDATE barang SET stok = stok + ? WHERE id_barang = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("is", $transaksi['jumlah'], $transaksi['id_barang']);
            $stmt->execute();
            
            // Delete transaksi
            $query = "DELETE FROM transaksi WHERE id_transaksi = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $id_transaksi);
            $stmt->execute();
            
            header('Location: transaksi.php?success=delete');
            exit;
        }
    }
}

// Get all transaksi
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$date_filter = isset($_GET['date']) ? sanitize($_GET['date']) : '';

$query = "SELECT t.*, b.nama_barang, b.harga, p.nama_pembeli 
          FROM transaksi t 
          JOIN barang b ON t.id_barang = b.id_barang 
          JOIN pembeli p ON t.id_pembeli = p.id_pembeli 
          WHERE 1=1";

if ($search) {
    $query .= " AND (t.id_transaksi LIKE '%$search%' OR b.nama_barang LIKE '%$search%' OR p.nama_pembeli LIKE '%$search%')";
}

if ($date_filter) {
    $query .= " AND t.tanggal = '$date_filter'";
}

$query .= " ORDER BY t.tanggal DESC, t.id_transaksi DESC";

// Execute main query and store temporarily
$result_main = $conn->query($query);

// Debug: Check if query executed
if (!$result_main) {
    echo "<script>console.error('Query error: " . $conn->error . "');</script>";
    $result_main = $conn->query("SELECT t.*, b.nama_barang, p.nama_pembeli FROM transaksi t JOIN barang b ON t.id_barang = b.id_barang JOIN pembeli p ON t.id_pembeli = p.id_pembeli ORDER BY t.tanggal DESC");
}

// Get statistics
$stat_query = "SELECT COUNT(*) as total, SUM(total_harga) as total_pendapatan FROM transaksi";
if ($date_filter) {
    $stat_query .= " WHERE tanggal = '$date_filter'";
}
$stats = $conn->query($stat_query)->fetch_assoc();

// Get barang and pembeli for form
$barang_list = $conn->query("SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang");
$pembeli_list = $conn->query("SELECT * FROM pembeli ORDER BY nama_pembeli");

// Include header BEFORE assigning to $result
include 'includes/header.php';

// Now assign to $result for use in the table
$result = $result_main;
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Transaksi</h1>
        <p class="page-subtitle">Kelola transaksi penjualan sepatu</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <button class="btn btn-secondary" onclick="printTransactions()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Cetak Laporan
        </button>
        <button class="btn btn-primary" onclick="openModal()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Transaksi
        </button>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 24px;">
    <div class="glass-card stat-card stat-green">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                <polyline points="17 6 23 6 23 12"></polyline>
            </svg>
        </div>
        <h3 class="stat-title">Total Transaksi</h3>
        <p class="stat-value"><?php echo $stats['total']; ?></p>
    </div>
    
    <div class="glass-card stat-card stat-yellow">
        <div class="stat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
        <h3 class="stat-title">Total Pendapatan</h3>
        <p class="stat-value"><?php echo formatRupiah($stats['total_pendapatan'] ?? 0); ?></p>
    </div>
</div>

<!-- Search and Filter -->
<div class="glass-card search-box">
    <form method="GET" action="" id="searchForm">
        <div style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 16px; align-items: center;">
            <div class="input-with-icon">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" name="search" class="glass-input" placeholder="Cari transaksi..." value="<?php echo htmlspecialchars($search); ?>" onkeyup="autoSubmitSearch(event)">
            </div>
            <div class="input-with-icon">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <input type="date" name="date" class="glass-input" value="<?php echo htmlspecialchars($date_filter); ?>" onchange="this.form.submit()">
            </div>
            <button type="submit" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
        </div>
    </form>
</div>

<!-- Table -->
<div class="glass-card table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id_transaksi']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pembeli']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo $row['jumlah']; ?> unit</td>
                        <td style="color: #4ade80;"><?php echo formatRupiah($row['total_harga']); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-icon btn-delete" onclick="deleteItem('<?php echo $row['id_transaksi']; ?>', '<?php echo htmlspecialchars($row['nama_barang']); ?>')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="empty-state">Tidak ada data transaksi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-overlay" onclick="closeModal()"></div>
    <div class="modal-content glass-card">
        <div class="modal-header">
            <h3>Tambah Transaksi</h3>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <form id="dataForm" method="POST" action="">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="id_pembeli">Pembeli</label>
                <select id="id_pembeli" name="id_pembeli" class="glass-input" required>
                    <option value="">Pilih Pembeli</option>
                    <?php while ($pembeli = $pembeli_list->fetch_assoc()): ?>
                        <option value="<?php echo $pembeli['id_pembeli']; ?>">
                            <?php echo htmlspecialchars($pembeli['nama_pembeli']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_barang">Produk</label>
                <select id="id_barang" name="id_barang" class="glass-input" required onchange="updatePrice()">
                    <option value="">Pilih Produk</option>
                    <?php while ($barang = $barang_list->fetch_assoc()): ?>
                        <option value="<?php echo $barang['id_barang']; ?>" 
                                data-harga="<?php echo $barang['harga']; ?>" 
                                data-stok="<?php echo $barang['stok']; ?>">
                            <?php echo htmlspecialchars($barang['nama_barang']); ?> - Stok: <?php echo $barang['stok']; ?> - <?php echo formatRupiah($barang['harga']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <small id="stokInfo" style="color: var(--text-muted); display: block; margin-top: 8px;"></small>
            </div>
            
            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" class="glass-input" placeholder="0" min="1" required oninput="updatePrice()">
            </div>
            
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" class="glass-input" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="glass-card" style="background: rgba(34, 197, 94, 0.1); border-color: rgba(34, 197, 94, 0.3); padding: 20px;">
                <p style="color: var(--text-secondary); margin-bottom: 8px;">Total Harga:</p>
                <p id="totalHarga" style="color: #4ade80; font-size: 24px; font-weight: 700;">Rp 0</p>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<style>
select.glass-input {
    padding: 16px 20px;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 48px;
}

select.glass-input option {
    background: #2d1b4e;
    color: white;
    padding: 12px;
}
</style>

<script>
function openModal() {
    document.getElementById('modal').classList.add('active');
    document.getElementById('dataForm').reset();
    document.getElementById('tanggal').value = '<?php echo date('Y-m-d'); ?>';
    updatePrice();
}

function closeModal() {
    document.getElementById('modal').classList.remove('active');
}

function updatePrice() {
    const barangSelect = document.getElementById('id_barang');
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaEl = document.getElementById('totalHarga');
    const stokInfoEl = document.getElementById('stokInfo');
    
    const selectedOption = barangSelect.options[barangSelect.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        const harga = parseFloat(selectedOption.dataset.harga);
        const stok = parseInt(selectedOption.dataset.stok);
        const jumlah = parseInt(jumlahInput.value) || 0;
        
        stokInfoEl.textContent = `Stok tersedia: ${stok} unit`;
        
        if (jumlah > stok) {
            stokInfoEl.style.color = '#f87171';
            stokInfoEl.textContent += ' - Stok tidak cukup!';
            jumlahInput.max = stok;
        } else {
            stokInfoEl.style.color = 'var(--text-muted)';
        }
        
        const total = harga * jumlah;
        totalHargaEl.textContent = formatRupiah(total);
    } else {
        stokInfoEl.textContent = '';
        totalHargaEl.textContent = 'Rp 0';
    }
}

function formatRupiah(angka) {
    const numberString = angka.toString();
    const split = numberString.split('.');
    const sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    const ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        const separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    return 'Rp ' + rupiah;
}

function deleteItem(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?\n\nProduk: ' + nama + '\n\nStok produk akan dikembalikan.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id_transaksi" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
