
document.addEventListener('DOMContentLoaded', function () {
    const password        = document.getElementById('inputPassword4');
    const confirmPassword = document.getElementById('inputConfirmPassword');
    const matchMsg        = document.getElementById('password-match-msg');
    const submitBtn       = document.getElementById('signup-btn');

    function checkPasswords() {
        if (confirmPassword.value === '') {
            matchMsg.textContent = '';
            submitBtn.disabled = true;
            return;
        }

        if (password.value === confirmPassword.value) {
            matchMsg.textContent = '✅ Passwords match';
            matchMsg.style.color = 'green';
            submitBtn.disabled = false;
        } else {
            matchMsg.textContent = '❌ Passwords do not match';
            matchMsg.style.color = 'red';
            submitBtn.disabled = true;
        }
    }

    password.addEventListener('input', checkPasswords);
    confirmPassword.addEventListener('input', checkPasswords);
});
