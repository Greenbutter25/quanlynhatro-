<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/auth.php
 * Xử lý AJAX đăng nhập & đổi mật khẩu qua callApi()
 */

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const loginAlert = document.getElementById('loginAlert');
    const btnLogin = document.getElementById('btnLogin');

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(loginForm);
            formData.append('action', 'login');

            const spinner = btnLogin.querySelector('.spinner-border');
            if (spinner) spinner.classList.remove('d-none');
            btnLogin.disabled = true;
            loginAlert.classList.add('d-none');

            const res = await callApi('auth', formData, {}, { silent: true });
            if (res.success) {
                window.location.href = res.data.redirect;
            } else {
                loginAlert.textContent = res.message;
                loginAlert.classList.remove('d-none');
                if (spinner) spinner.classList.add('d-none');
                btnLogin.disabled = false;
            }
        });
    }

    const changePassForm = document.getElementById('changePasswordForm');
    if (changePassForm) {
        changePassForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await callApi('auth', changePassForm, { action: 'change_password' });
            if (res.success) {
                showToast(res.message, 'success');
                changePassForm.reset();
            }
        });
    }
});
