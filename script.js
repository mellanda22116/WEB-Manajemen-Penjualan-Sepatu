// Toko Mellanda JavaScript

// Toggle Notification Dropdown
function toggleNotifications(event) {
    event.preventDefault();
    const dropdown = document.getElementById('notificationDropdown');
    const backdrop = document.getElementById('notificationBackdrop');
    const body = document.body;
    
    dropdown.classList.toggle('active');
    backdrop.classList.toggle('active');
    
    // Prevent body scroll when overlay is open
    if (dropdown.classList.contains('active')) {
        body.style.overflow = 'hidden';
    } else {
        body.style.overflow = '';
    }
}

// Close notifications
function closeNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    const backdrop = document.getElementById('notificationBackdrop');
    const body = document.body;
    
    dropdown.classList.remove('active');
    backdrop.classList.remove('active');
    body.style.overflow = '';
}

// Close on ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeNotifications();
    }
});

// Auto submit search with debounce
let searchTimeout;
function autoSubmitSearch(event) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
        event.target.form.submit();
    }, 500); // Wait 500ms after user stops typing
}

// Print Dashboard Report
function printReport() {
    window.print();
}

// Print Transactions Report
function printTransactions() {
    window.print();
}

// Format currency input
document.addEventListener('DOMContentLoaded', function() {
    // Auto uppercase for nama barang and nama pembeli
    const namaInputs = document.querySelectorAll('input[name="nama_barang"], input[name="nama_pembeli"]');
    namaInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
    
    // Success message auto hide
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('modal');
        if (modal && modal.classList.contains('active')) {
            closeModal();
        }
    }
});

// Format rupiah
function formatRupiah(angka) {
    const numberString = angka.toString().replace(/[^,\d]/g, '');
    const split = numberString.split(',');
    const sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    const ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        const separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + rupiah;
}
