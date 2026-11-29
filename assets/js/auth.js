// Client-side validation for login/signup forms (server re-validates everything).
document.querySelectorAll('form.needs-validation').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        var pw = form.querySelector('#password');
        var confirm = form.querySelector('#confirm_password');
        if (confirm) {
            confirm.setCustomValidity(pw.value !== confirm.value ? 'Passwords do not match' : '');
        }
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
