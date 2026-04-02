// Common JS utilities for College Complaint System

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    form.addEventListener('submit', function(e) {
        let valid = true;
        const required = form.querySelectorAll('[required]');
        required.forEach(field => {
            if (!field.value.trim()) {
                showAlert(field.parentNode, 'This field is required.', 'danger');
                valid = false;
            }
        });
        if (!valid) {
            e.preventDefault();
            showAlert(form, 'Please fill all required fields.', 'warning');
        }
        return valid;
    });
}

// Show alert
function showAlert(container, message, type = 'info') {
    let alert = container.querySelector('.alert');
    if (alert) alert.remove();
    alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    container.prepend(alert);
}

// File preview
function previewFile(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-validate forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        if (form.id) validateForm(form.id);
    });
    
    // Confirm delete
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this complaint?')) {
                e.preventDefault();
            }
        });
    });
});

