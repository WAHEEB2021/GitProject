// عنوان الـ Backend API - عدّله حسب مكان تشغيل السيرفر عندك
const API_BASE = '../backend/api';

function showAlert(message, type = 'danger') {
    const box = document.getElementById('alertBox');
    box.textContent = message;
    box.className = `alert alert-${type}`;
}

// ===== نموذج تسجيل الدخول =====
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const res = await fetch(`${API_BASE}/login.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password }),
            });
            const data = await res.json();

            if (res.ok) {
                showAlert(data.message, 'success');
            } else {
                showAlert(data.error || 'حدث خطأ');
            }
        } catch (err) {
            showAlert('تعذر الاتصال بالخادم');
        }
    });
}

// ===== نموذج إنشاء الحساب =====
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const full_name = document.getElementById('fullName').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const res = await fetch(`${API_BASE}/register.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ full_name, email, password }),
            });
            const data = await res.json();

            if (res.ok) {
                showAlert(data.message, 'success');
                setTimeout(() => window.location.href = 'index.html', 1500);
            } else {
                showAlert(data.error || 'حدث خطأ');
            }
        } catch (err) {
            showAlert('تعذر الاتصال بالخادم');
        }
    });
}
