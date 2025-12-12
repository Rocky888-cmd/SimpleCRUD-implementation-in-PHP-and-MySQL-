// js/script.js - Optional JavaScript enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const fade = new bootstrap.Alert(alert);
            fade.close();
        });
    }, 5000);
    
    // Confirm before delete (additional to inline onclick)
    const deleteButtons = document.querySelectorAll('a.btn-danger');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
});