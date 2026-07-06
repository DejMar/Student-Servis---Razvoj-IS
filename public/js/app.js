/**
 * Student Servis - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
  initAlertDismiss();
  initFormValidation();
});

/**
 * Auto-dismiss success alerts after 5 seconds.
 */
function initAlertDismiss() {
  const successAlerts = document.querySelectorAll('.alert-success');

  successAlerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.3s ease';
      alert.style.opacity = '0';
      setTimeout(function () {
        alert.remove();
      }, 300);
    }, 5000);
  });
}

/**
 * Basic client-side form validation for required fields.
 */
function initFormValidation() {
  const forms = document.querySelectorAll('form.form');

  forms.forEach(function (form) {
    form.addEventListener('submit', function (event) {
      const requiredFields = form.querySelectorAll('[required]');
      let isValid = true;

      requiredFields.forEach(function (field) {
        if (!field.value.trim()) {
          isValid = false;
          field.style.borderColor = '#dc2626';
        } else {
          field.style.borderColor = '';
        }
      });

      if (!isValid) {
        event.preventDefault();
      }
    });
  });
}
