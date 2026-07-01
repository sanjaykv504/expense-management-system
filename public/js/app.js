document.addEventListener('DOMContentLoaded', function () {
    // Auto-fade notifications/alerts after 4 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 4000);
    });

    // Delete confirmation prompt
    const deleteForms = document.querySelectorAll('.delete-expense-form');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('Are you sure you want to delete this expense? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
});
