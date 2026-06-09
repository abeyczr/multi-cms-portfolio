@extends($layout)
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap');

    /* Reset & Base */
    .login-modern * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .login-modern {
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-attachment: fixed;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    /* Animasi Latar Belakang (Particles Effect) */
    .login-modern .bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
    }

    .login-modern .bg-animation span {
        position: absolute;
        display: block;
        width: 20px;
        height: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: floatBubble 15s infinite linear;
        bottom: -150px;
    }

    @keyframes floatBubble {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 0;
        }
        10% {
            opacity: 0.8;
        }
        90% {
            opacity: 0.5;
        }
        100% {
            transform: translateY(-100vh) rotate(720deg);
            opacity: 0;
        }
    }

    /* Glassmorphism Card */
    .login-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border-radius: 2rem;
        padding: 2.5rem;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeInUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        position: relative;
        z-index: 2;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Judul */
    .login-title {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-title h1 {
        font-size: 1.9rem;
        font-weight: 700;
        background: linear-gradient(135deg, #FFFFFF, #E0D6FF);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.5px;
    }

    .login-title p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        margin-top: 0.5rem;
        font-weight: 400;
    }

    /* Alert Modern */
    .alert-modern {
        background: rgba(255, 75, 75, 0.2);
        backdrop-filter: blur(8px);
        border-left: 4px solid #ff4d4d;
        border-radius: 1rem;
        padding: 0.8rem 1rem;
        margin-bottom: 1.5rem;
        color: #fff;
        font-size: 0.85rem;
        font-weight: 500;
        animation: shakeX 0.5s ease;
    }

    @keyframes shakeX {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }

    /* Input Group Modern */
    .input-group-modern {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .input-group-modern i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
        transition: color 0.2s ease;
        z-index: 1;
    }

    .input-group-modern input {
        width: 100%;
        padding: 0.9rem 1rem 0.9rem 2.8rem;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 1rem;
        font-size: 0.95rem;
        color: #fff;
        font-weight: 500;
        transition: all 0.25s ease;
        outline: none;
    }

    .input-group-modern input:focus {
        border-color: #ffffff;
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
    }

    .input-group-modern input::placeholder {
        color: rgba(255, 255, 255, 0.6);
        font-weight: 400;
    }

    /* Checkbox Modern */
    .checkbox-modern {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.85rem;
        user-select: none;
    }

    .checkbox-modern input {
        width: 18px;
        height: 18px;
        accent-color: #764ba2;
        cursor: pointer;
        margin: 0;
    }

    /* Tombol Modern dengan Loading */
    .btn-login {
        width: 100%;
        padding: 0.9rem;
        background: linear-gradient(105deg, #ffffff 0%, #f0ecff 100%);
        border: none;
        border-radius: 1rem;
        font-weight: 700;
        font-size: 1rem;
        color: #5a3d8c;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        cursor: pointer;
        transition: all 0.25s ease;
        margin-top: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .btn-login:hover {
        transform: scale(1.02);
        background: linear-gradient(105deg, #ffffff 0%, #e6defa 100%);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-login:active {
        transform: scale(0.98);
    }

    .btn-login .btn-spinner {
        width: 20px;
        height: 20px;
        border: 2px solid #5a3d8c;
        border-top-color: transparent;
        border-radius: 50%;
        display: inline-block;
        animation: spin 0.7s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Link lupa password? (optional tambahan) */
    .login-footer {
        text-align: center;
        margin-top: 1.8rem;
        font-size: 0.8rem;
    }

    .login-footer a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: color 0.2s;
        font-weight: 500;
    }

    .login-footer a:hover {
        color: white;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 520px) {
        .login-card {
            padding: 1.8rem;
        }
        .login-title h1 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="login-modern">
    <!-- Background animasi partikel dinamis -->
    <div class="bg-animation" id="particles"></div>

    <div class="login-card">
        <div class="login-title">
            <h1>Login CMS Portfolio</h1>
            <p>Silahkan isi Username dan Password Anda</p>
        </div>

        @if($errors->any())
            <div class="alert-modern">
                <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i> {{ $errors->first() }}
            </div>
        @endif

        <form name="loginForm" action="{{ route('auth.login') }}" method="POST" id="modernLoginForm">
            @csrf
            <!-- Username / Email -->
            <div class="input-group-modern">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username atau Email" required autocomplete="username" autofocus>
            </div>

            <!-- Password -->
            <div class="input-group-modern">
                <i class="fa fa-key"></i>
                <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
            </div>

            <!-- Remember Me + (optional tambahan link lupa password, tapi tetap elegan) -->
            <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 1.5rem; flex-wrap: wrap;">
                <label class="checkbox-modern">
                    <input type="checkbox" name="rememberme" value="true"> 
                    <span>Ingat Saya</span>
                </label>
                <div class="login-footer" style="margin-top: 0;">
                    <a href="#"><i class="fa fa-lock"></i> Lupa password?</a>
                </div>
            </div>

            <!-- Tombol Login dengan animasi loading modern -->
            <button type="submit" class="btn-login" id="loginBtn">
                <span id="btnText">MASUK</span>
                <i class="fa fa-arrow-right" id="btnIcon"></i>
                <span id="btnSpinner" style="display: none;"></span>
            </button>
        </form>

        <div class="login-footer" style="margin-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 1.2rem;">
            <span style="opacity: 0.7;">&copy; CMS Portfolio — Keamanan Terenkripsi</span>
        </div>
    </div>
</div>

<script>
    // Animasi partikel modern
    (function createParticles() {
        const container = document.getElementById('particles');
        const particleCount = 55;
        for (let i = 0; i < particleCount; i++) {
            const span = document.createElement('span');
            const size = Math.random() * 30 + 8;
            span.style.width = size + 'px';
            span.style.height = size + 'px';
            span.style.left = Math.random() * 100 + '%';
            span.style.animationDelay = Math.random() * 20 + 's';
            span.style.animationDuration = Math.random() * 12 + 8 + 's';
            span.style.background = `rgba(255, 255, 255, ${Math.random() * 0.2 + 0.05})`;
            span.style.backdropFilter = 'blur(2px)';
            container.appendChild(span);
        }
    })();

    // Loading state pada tombol saat submit (agar ada feedback modern)
    const form = document.getElementById('modernLoginForm');
    const loginBtn = document.getElementById('loginBtn');
    const btnText = document.getElementById('btnText');
    const btnIcon = document.getElementById('btnIcon');
    const btnSpinner = document.getElementById('btnSpinner');

    if (form) {
        form.addEventListener('submit', function(e) {
            // Validasi sederhana agar tidak submit kosong (tetap pakai required attribute)
            const username = form.querySelector('input[name="username"]').value.trim();
            const password = form.querySelector('input[name="password"]').value;
            if (!username || !password) {
                e.preventDefault();
                // Jika kosong, tampilkan alert modern (opsional)
                const errorDiv = document.querySelector('.alert-modern');
                if (!errorDiv) {
                    const alertBox = document.createElement('div');
                    alertBox.className = 'alert-modern';
                    alertBox.innerHTML = '<i class="fa fa-exclamation-circle"></i> Username dan password harus diisi.';
                    form.insertBefore(alertBox, form.firstChild);
                    setTimeout(() => alertBox.remove(), 3000);
                }
                return;
            }

            // Tampilkan spinner dan disable button, ganti teks
            e.preventDefault(); // Kita submit manual setelah animasi? Tidak, biarkan tetap submit tapi dengan loading state.
            // Karena ingin tetap submit form, kita lakukan override: show loading lalu submit asli.
            btnText.innerText = 'Memproses';
            btnIcon.style.display = 'none';
            btnSpinner.style.display = 'inline-block';
            btnSpinner.className = 'btn-spinner';
            loginBtn.disabled = true;
            loginBtn.style.opacity = '0.8';

            // Submit form secara native setelah efek loading (agar tidak hang)
            setTimeout(() => {
                form.submit();
            }, 150);
        });
    }

    // Efek tambahan: menghilangkan alert otomatis jika ada error (optional)
    document.addEventListener('DOMContentLoaded', function() {
        const alertBox = document.querySelector('.alert-modern');
        if (alertBox && !alertBox.innerText.includes('Memproses')) {
            setTimeout(() => {
                alertBox.style.transition = 'opacity 0.5s';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 500);
            }, 4000);
        }
    });
</script>

@endsection