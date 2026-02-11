// ============================================
// SCRIPT UNTUK FILE STORAGE SYSTEM
// ============================================

// Konfirmasi hapus file
function confirmDelete(message) {
    return confirm(message || 'Yakin ingin menghapus data ini?');
}

// Preview file name saat upload
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file-input');
    const fileName = document.getElementById('file-name');
    
    if(fileInput && fileName) {
        fileInput.addEventListener('change', function() {
            if(this.files.length > 0) {
                fileName.textContent = this.files[0].name;
            }
        });
    }
});

// Auto-hide alert messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
});

// Format file size
function formatFileSize(bytes) {
    if(bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Validasi file size sebelum upload
function validateFileSize(input) {
    const maxSize = 10 * 1024 * 1024; // 10MB
    if(input.files[0] && input.files[0].size > maxSize) {
        alert('File terlalu besar! Maksimal 10MB');
        input.value = '';
        return false;
    }
    return true;
}

// Smooth scroll untuk anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});