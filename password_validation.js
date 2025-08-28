document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const confirm_password = document.getElementById('confirm_password');
    const passwordWarning = document.getElementById('passwordWarning');
    const confirmWarning = document.getElementById('confirmWarning');

    form.addEventListener('submit', function(e) {
        let valid = true;

        // Password regex validation
        const pwdRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
        if (!pwdRegex.test(password.value)) {
            passwordWarning.textContent = '❌ Password must be at least 8 characters, include 1 uppercase, 1 number, and 1 special character.';
            valid = false;
        } else {
            passwordWarning.textContent = '';
        }

        // Confirm password match
        if (password.value !== confirm_password.value) {
            confirmWarning.textContent = '❌ Password and Confirm Password do not match!';
            valid = false;
        } else {
            confirmWarning.textContent = '';
        }

        if (!valid) e.preventDefault();
    });

    const togglePassword = document.getElementById('togglePassword');
    togglePassword.addEventListener('click', () => {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;
        togglePassword.classList.toggle('fa-eye');
        togglePassword.classList.toggle('fa-eye-slash');
    });

    const toggleConfirm = document.getElementById('toggleConfirm');
    toggleConfirm.addEventListener('click', () => {
        const type = confirm_password.type === 'password' ? 'text' : 'password';
        confirm_password.type = type;
        toggleConfirm.classList.toggle('fa-eye');
        toggleConfirm.classList.toggle('fa-eye-slash');
    });
});
