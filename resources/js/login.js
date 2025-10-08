var emailField = document.getElementById('emailContainer');
var phoneField = document.getElementById('phoneContainer');
var messagePass = document.getElementById('messagePass');

var emailInput = document.getElementById('email');
var phoneInput = document.getElementById('phone-input');
var passwordInput = document.getElementById('password');

const emailBtn = document.getElementById('emailBtn');
const phoneBtn = document.getElementById('phoneBtn');

var lowerMsg = document.getElementById('lowerMsg');
var upperMsg = document.getElementById('upperMsg');
var numberMsg = document.getElementById('numberMsg');
var lengthMsg = document.getElementById('lengthMsg');

function showPhoneField() {
    if (phoneField.classList.contains('hidden')) {
        emailField.classList.add('hidden');
        phoneField.classList.remove('hidden');
    }

    phoneBtn.disabled = true;
    emailBtn.disabled = false;

    phoneInput.required = true;
    emailInput.required = false;
}

function showEmailField() {
    if (emailField.classList.contains('hidden')) {
        emailField.classList.remove('hidden');
        phoneField.classList.add('hidden');
    }

    phoneBtn.disabled = false;
    emailBtn.disabled = true;

    phoneInput.required = false;
    emailInput.required = true;
}

document.addEventListener('DOMContentLoaded', function () {
    emailBtn.addEventListener('click', showEmailField);
    phoneBtn.addEventListener('click', showPhoneField);
});

passwordInput.onfocus = function () {
    document.getElementById('messagePass').classList.remove('hidden');
};

passwordInput.onblur = function () {
    document.getElementById('messagePass').classList.add('hidden');
};

passwordInput.onkeyup = function () {
    // Validate lowercase letters
    var lowerCaseLetters = /[a-z]/g;
    if (passwordInput.value.match(lowerCaseLetters)) {
        lowerMsg.classList.remove('invalid');
        lowerMsg.classList.add('valid');
    } else {
        lowerMsg.classList.remove('valid');
        lowerMsg.classList.add('invalid');
    }

    // Validate capital letters
    var upperCaseLetters = /[A-Z]/g;
    if (passwordInput.value.match(upperCaseLetters)) {
        upperMsg.classList.remove('invalid');
        upperMsg.classList.add('valid');
    } else {
        upperMsg.classList.remove('valid');
        upperMsg.classList.add('invalid');
    }

    // Validate numbers
    var numbers = /[0-9]/g;
    if (passwordInput.value.match(numbers)) {
        numberMsg.classList.remove('invalid');
        numberMsg.classList.add('valid');
    } else {
        numberMsg.classList.remove('valid');
        numberMsg.classList.add('invalid');
    }

    // Validate length
    if (8 <= passwordInput.value.length && passwordInput.value.length <= 50) {
        lengthMsg.classList.remove('invalid');
        lengthMsg.classList.add('valid');
    } else {
        lengthMsg.classList.remove('valid');
        lengthMsg.classList.add('invalid');
    }
};
