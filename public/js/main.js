/**
 * Main JavaScript for Carbon Footprint Tracker
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize Bootstrap popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Handle notification clicks
    document.querySelectorAll('.notification-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            var notificationId = this.dataset.notificationId;
            markNotificationAsRead(notificationId);
        });
    });

    // Form validation
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});

/**
 * Mark a notification as read via AJAX
 */
function markNotificationAsRead(notificationId) {
    fetch('?controller=notification&action=markAsRead&id=' + notificationId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector('.notification-item[data-notification-id="' + notificationId + '"]')
                .classList.remove('bg-light');
            updateNotificationCounter();
        }
    })
    .catch(error => console.error('Error marking notification as read:', error));
}

/**
 * Update the notification counter
 */
function updateNotificationCounter() {
    const counter = document.querySelector('.notification-counter');
    if (counter) {
        const currentCount = parseInt(counter.textContent);
        if (currentCount > 0) {
            counter.textContent = currentCount - 1;
            if (currentCount - 1 === 0) {
                counter.style.display = 'none';
            }
        }
    }
} 