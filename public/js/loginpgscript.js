document.addEventListener('DOMContentLoaded', function() {
    // 1. Password Toggle
    document.querySelector('.toggle-password')?.addEventListener('click', function() {
        const password = document.getElementById('password');
        const isVisible = password.type === 'text';
        password.type = isVisible ? 'password' : 'text';
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });

    // 2. Form Submission - NOW ACCEPTS ANY VALID EMAIL
    document.getElementById('loginForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        const loginBtn = document.querySelector('.login-btn');

        // Basic validation (REQUIRES these conditions)
        if (!email.includes('@') && email.includes(' ')) {
            showError('Please enter a valid email/username');
            return;
        }

        if (password.length < 6) {
            showError('Password must be at least 6 characters');
            return;
        }

        // ==== KEY CHANGE: Accepts ANY email/password meeting above criteria ====
        loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
        
        // Simulate successful login (remove setTimeout in production)
        setTimeout(() => {
            console.log("Logged in as:", email); // For debugging
            window.location.href = 'dashboard.html'; // Redirect
        }, 1000);
    });

    function showError(message) {
        const errorElement = document.getElementById('errorMessage');
        if (errorElement) {
            errorElement.querySelector('#errorText').textContent = message;
            errorElement.style.display = 'flex';
        }
    }
});