<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            background: #f8fafc;
            overflow: hidden;
        }

        /* LEFT PANEL — Visual */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
            padding: 40px;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: -30%; right: -30%;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -30%; left: -30%;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .login-left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 450px;
        }
        .login-left h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .login-left p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .login-left-icon {
            font-size: 8rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .login-features {
            list-style: none;
            padding: 0;
            text-align: left;
            display: inline-block;
        }
        .login-features li {
            padding: 8px 0;
            font-size: 1rem;
            opacity: 0.95;
        }
        .login-features i {
            color: #a78bfa;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* RIGHT PANEL — Form */
        .login-right {
            width: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
        }
        .login-form-container {
            width: 100%;
            max-width: 380px;
        }
        .login-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            color: #4f46e5;
        }
        .login-logo i { font-size: 2.2rem; }
        .login-logo span {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .login-form-container h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1e293b;
        }
        .login-form-container .subtitle {
            color: #64748b;
            margin-bottom: 35px;
            font-size: 0.95rem;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .input-group-text {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            color: #64748b;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .toggle-password {
            cursor: pointer;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            color: #64748b;
            transition: all 0.2s;
            user-select: none;
        }
        .toggle-password:hover { color: #4f46e5; background: #eef2ff; }

        .btn-login {
            padding: 13px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            color: white;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(79,70,229,0.3);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.4);
            color: white;
        }
        .btn-login:active { transform: translateY(0); }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .back-link:hover { color: #4f46e5; gap: 12px; }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #94a3b8;
            font-size: 0.85rem;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider::before { margin-right: 15px; }
        .divider::after { margin-left: 15px; }

        /* Responsive */
        @media (max-width: 991px) {
            .login-left { display: none; }
            .login-right { width: 100%; }
        }
    </style>
</head>
<body>

<!-- ============= LEFT PANEL ============= -->
<div class="login-left d-none d-lg-flex">
    <div class="login-left-content">
        <i class="bi bi-shop login-left-icon"></i>
        <h2>Selamat Datang di Kasir App</h2>
        <p>Solusi lengkap untuk mengelola toko Anda dengan efisien dan modern.</p>
        <ul class="login-features">
            <li><i class="bi bi-check-circle-fill"></i> Manajemen transaksi cepat</li>
            <li><i class="bi bi-check-circle-fill"></i> Stok otomatis terkontrol</li>
            <li><i class="bi bi-check-circle-fill"></i> Laporan penjualan real-time</li>
            <li><i class="bi bi-check-circle-fill"></i> Cetak struk thermal</li>
        </ul>
    </div>
</div>

<!-- ============= RIGHT PANEL — FORM ============= -->
<div class="login-right">
    <div class="login-form-container">

        <div class="login-logo">
            <i class="bi bi-shop"></i>
            <span>Kasir App</span>
        </div>

        <h3>Selamat Datang Kembali 👋</h3>
        <p class="subtitle">Silakan login untuk melanjutkan ke dashboard</p>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= esc(session()->getFlashdata('error')) ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <div><?= esc(session()->getFlashdata('success')) ?></div>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?= base_url('auth/attempt') ?>" method="post" id="formLogin">
            <?= csrf_field() ?>

            <!-- Username -->
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <!-- Password with toggle -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control" placeholder="Masukkan password" required>
                    <span class="input-group-text toggle-password" id="togglePassword"
                          title="Tampilkan / sembunyikan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <!-- Tombol Login -->
            <button type="submit" class="btn btn-login w-100 mt-3">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

            <div class="divider">atau</div>

            <div class="text-center">
                <a href="<?= base_url('/') ?>" class="back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </form>

        <!-- Info Default -->
        <div class="alert alert-info mt-4" style="background: #eef2ff; color: #4f46e5;">
            <i class="bi bi-info-circle-fill"></i>
            <div style="font-size: 0.85rem;">
                <strong>Default Login:</strong><br>
                Username: <code>admin</code> | Password: <code>admin123</code>
            </div>
        </div>

    </div>
</div>

<script>
// === Toggle Show/Hide Password ===
const passwordInput = document.getElementById('passwordInput');
const toggleBtn     = document.getElementById('togglePassword');
const eyeIcon       = document.getElementById('eyeIcon');

toggleBtn.addEventListener('click', function() {
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
        toggleBtn.title = 'Sembunyikan password';
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
        toggleBtn.title = 'Tampilkan password';
    }
    passwordInput.focus();
});

// Auto-focus username saat halaman load
window.addEventListener('load', () => {
    document.querySelector('input[name="username"]').focus();
});
</script>

</body>
</html>