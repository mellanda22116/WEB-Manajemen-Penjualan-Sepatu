<?php
require_once 'config.php';
requireLogin();

$page_title = 'Data Produk - Toko Mellanda';
$active_page = 'barang';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $id_barang = generateId('BRG', 'barang', 'id_barang');
        $nama_barang = strtoupper(sanitize($_POST['nama_barang']));
        $harga = floatval($_POST['harga']);
        $stok = intval($_POST['stok']);
        
        $query = "INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssdi", $id_barang, $nama_barang, $harga, $stok);
        $stmt->execute();
        
        header('Location: barang.php?success=add');
        exit;
    }
    elseif ($action == 'edit') {
        $id_barang = sanitize($_POST['id_barang']);
        $nama_barang = strtoupper(sanitize($_POST['nama_barang']));
        $harga = floatval($_POST['harga']);
        $stok = intval($_POST['stok']);
        
        $query = "UPDATE barang SET nama_barang = ?, harga = ?, stok = ? WHERE id_barang = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sdis", $nama_barang, $harga, $stok, $id_barang);
        $stmt->execute();
        
        header('Location: barang.php?success=edit');
        exit;
    }
    elseif ($action == 'delete') {
        $id_barang = sanitize($_POST['id_barang']);
        
        $query = "DELETE FROM barang WHERE id_barang = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $id_barang);
        $stmt->execute();
        
        header('Location: barang.php?success=delete');
        exit;
    }
}

// Get all products
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM barang";
if ($search) {
    $search_term = $conn->real_escape_string($search);
    $query .= " WHERE nama_barang LIKE '%$search_term%' OR id_barang LIKE '%$search_term%'";
}
$query .= " ORDER BY id_barang ASC";

// Execute query and store in main result variable
$result_main = $conn->query($query);

// Debug: Check if query executed
if (!$result_main) {
    echo "<script>console.error('Query error: " . $conn->error . "');</script>";
    $result_main = $conn->query("SELECT * FROM barang ORDER BY id_barang ASC");
}

// Include header BEFORE assigning to $result to avoid conflicts
include 'includes/header.php';

// Now assign to $result for use in the table
$result = $result_main;
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Produk</h1>
        <p class="page-subtitle">Kelola data produk sepatu Toko Mellanda</p>
    </div>
    <button class="btn btn-primary" onclick="openModal()">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Produk
    </button>
</div>

<!-- Search Box -->
<div class="glass-card search-box">
    <form method="GET" action="" id="searchForm">
        <div class="input-with-icon">
            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" name="search" class="glass-input" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>" onkeyup="autoSubmitSearch(event)">
            <button type="submit" class="btn btn-primary" style="margin-left: 12px;">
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
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id_barang']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo formatRupiah($row['harga']); ?></td>
                        <td>
                            <span class="badge <?php echo $row['stok'] < 10 ? 'badge-warning' : 'badge-success'; ?>">
                                <?php echo $row['stok']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-icon btn-edit" onclick="editItem(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <button class="btn-icon btn-delete" onclick="deleteItem('<?php echo $row['id_barang']; ?>', '<?php echo htmlspecialchars($row['nama_barang']); ?>')">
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
                    <td colspan="5" class="empty-state">Tidak ada data produk</td>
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
            <h3 id="modalTitle">Tambah Produk</h3>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <form id="dataForm" method="POST" action="">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id_barang" id="id_barang">
            
            <div class="form-group">
                <label for="nama_barang">Nama Produk</label>
                <input type="text" id="nama_barang" name="nama_barang" class="glass-input" placeholder="Contoh: NIKE AIR MAX 270" required>
            </div>
            
            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" class="glass-input" placeholder="0" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" class="glass-input" placeholder="0" min="0" required>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').classList.add('active');
    document.getElementById('modalTitle').textContent = 'Tambah Produk';
    document.getElementById('formAction').value = 'add';
    document.getElementById('dataForm').reset();
}

function closeModal() {
    document.getElementById('modal').classList.remove('active');
}

function editItem(data) {
    openModal();
    document.getElementById('modalTitle').textContent = 'Edit Produk';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('id_barang').value = data.id_barang;
    document.getElementById('nama_barang').value = data.nama_barang;
    document.getElementById('harga').value = data.harga;
    document.getElementById('stok').value = data.stok;
}

function deleteItem(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus produk "' + nama + '"?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id_barang" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
