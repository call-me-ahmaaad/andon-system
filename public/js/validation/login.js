const loginForm = document.getElementById('login-form');

const username = document.getElementById('username');
const usernameStatus = document.getElementById('username-status');
const password = document.getElementById('password');
const passwordStatus = document.getElementById('password-status');

const loginBtn = document.getElementById('login-btn');

loginBtn.addEventListener('click', function (e) {
    e.preventDefault();

    let error = 0;

    if (username.value.trim() === '') {
        usernameStatus.textContent = 'Username cannot be empty';
        error++;
    } else {
        usernameStatus.textContent = '';
    }

    if (password.value.trim() === '') {
        passwordStatus.textContent = 'Password cannot be empty';
        error++;
    } else {
        passwordStatus.textContent = '';
    }

    if (error === 0) {
        loginForm.submit();
    }
});
