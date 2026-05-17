/**
 * validation.js — Client-side form validation
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', (e) => {
            clearErrors(form);
            let valid = true;

            form.querySelectorAll('[required]').forEach(input => {
                if (!input.value.trim()) {
                    showError(input, 'This field is required.');
                    valid = false;
                }
            });

            form.querySelectorAll('[type="email"]').forEach(input => {
                if (input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
                    showError(input, 'Please enter a valid email address.');
                    valid = false;
                }
            });

            const pw  = form.querySelector('[name="password"]');
            const pw2 = form.querySelector('[name="confirm_password"]');
            if (pw && pw.value && pw.value.length < 6) {
                showError(pw, 'Password must be at least 6 characters.');
                valid = false;
            }
            if (pw && pw2 && pw.value !== pw2.value) {
                showError(pw2, 'Passwords do not match.');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    });

    function showError(input, msg) {
        input.classList.add('input-error');
        const err = document.createElement('div');
        err.className = 'error-text';
        err.textContent = msg;
        input.parentElement.appendChild(err);
    }

    function clearErrors(form) {
        form.querySelectorAll('.error-text').forEach(e => e.remove());
        form.querySelectorAll('.input-error').forEach(e => e.classList.remove('input-error'));
    }
});
