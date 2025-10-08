import './login.js';

const confirmPasswordInput = document.getElementById('confirm-password');
const passwordInput = document.getElementById('password');
const messageConfirmPass = document.getElementById('messageConfirmPass');

document.getElementById('forgotPasswordForm').addEventListener('submit', function (event) {
    if (passwordInput.value !== confirmPasswordInput.value) {
        event.preventDefault();

        messageConfirmPass.classList.remove('hidden');
    }
});

passwordInput.addEventListener('change', function () {
    if (passwordInput.value === confirmPasswordInput.value) {
        if (messageConfirmPass.classList.contains('hidden') == false) {
            messageConfirmPass.classList.add('hidden');
        }
    }
});

confirmPasswordInput.addEventListener('change', function () {
    if (passwordInput.value === confirmPasswordInput.value) {
        if (messageConfirmPass.classList.contains('hidden') == false) {
            messageConfirmPass.classList.add('hidden');
        }
    }
});
