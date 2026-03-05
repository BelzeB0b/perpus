<?php 
include 'koneksi.php'; 
session_start();

if (isset($_POST['login_proses'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($data = mysqli_fetch_assoc($result)) {
        $_SESSION['username'] = $username;
        $_SESSION['level'] = $data['level'];
        header("location:" . ($data['level'] == "admin" ? "halaman_admin.php" : "halaman_anggota.php"));
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PerpusAdmin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f8fafc; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 24px;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background: radial-gradient(ellipse 80% 50% at 20% 20%, rgba(99,102,241,0.07) 0%, transparent 60%),
                        radial-gradient(ellipse 60% 40% at 80% 80%, rgba(59,130,246,0.06) 0%, transparent 60%);
            pointer-events: none;
        }
        .login-wrapper { width: 100%; max-width: 420px; animation: fadeUp 0.5s ease; }
        .brand { text-align: center; margin-bottom: 32px; }
        .brand-logo {
            width: 56px; height: 56px; border-radius: 18px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: white; font-size: 1.5rem;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px; box-shadow: 0 8px 24px rgba(99,102,241,0.3);
        }
        .brand-name { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        .brand-sub { font-size: 0.8rem; color: #94a3b8; margin-top: 2px; }
        .login-card {
            background: white; border-radius: 24px; border: 1px solid #f1f5f9;
            box-shadow: 0 4px 32px rgba(0,0,0,0.07); padding: 36px 32px;
        }
        .card-title { font-size: 1.3rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
        .card-sub { font-size: 0.85rem; color: #94a3b8; margin-bottom: 28px; }
        .error-msg {
            display: flex; align-items: center; gap: 8px;
            background: #fff1f2; border: 1px solid #fecdd3; color: #be123c;
            padding: 12px 16px; border-radius: 12px; font-size: 0.875rem;
            font-weight: 500; margin-bottom: 20px; animation: shake 0.4s ease;
        }
        .field-group { margin-bottom: 18px; }
        .field-label { display: block; font-weight: 700; font-size: 0.8rem; color: #334155; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.4px; }
        .input-wrap { display: flex; align-items: center; border: 2px solid #e2e8f0; border-radius: 14px; overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; background: white; }
        .input-wrap:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59,130,246,0.1); }
        .input-prefix { padding: 0 14px; color: #94a3b8; font-size: 1rem; flex-shrink: 0; transition: color 0.2s; }
        .input-wrap:focus-within .input-prefix { color: #3b82f6; }
        .field-input { flex: 1; border: none; outline: none; padding: 13px 8px; font-size: 0.925rem; color: #0f172a; background: transparent; }
        .field-input::placeholder { color: #cbd5e1; }
        .toggle-pass { padding: 0 14px; color: #94a3b8; cursor: pointer; background: none; border: none; font-size: 1rem; transition: color 0.15s; flex-shrink: 0; }
        .toggle-pass:hover { color: #475569; }
        .btn-login {
            width: 100%; padding: 14px; border-radius: 14px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: white; font-weight: 700; font-size: 0.95rem; border: none; cursor: pointer;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35); transition: all 0.2s ease; margin-top: 8px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); }
        .btn-login:active { transform: scale(0.98); }
        .login-footer { text-align: center; margin-top: 24px; font-size: 0.78rem; color: #cbd5e1; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes shake { 0%,100% { transform: translateX(0); } 20%,60% { transform: translateX(-6px); } 40%,80% { transform: translateX(6px); } }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="brand">
            <div class="brand-logo"><i class="bi bi-book-half"></i></div>
            <div class="brand-name">PerpusAdmin</div>
            <div class="brand-sub">Sistem Manajemen Perpustakaan</div>
        </div>
        <div class="login-card">
            <h2 class="card-title">Selamat datang 👋</h2>
            <p class="card-sub">Masuk ke akun Anda untuk melanjutkan</p>
            <?php if (!empty($error)): ?>
            <div class="error-msg">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            <form method="POST" id="loginForm">
                <input type="hidden" name="login_proses" value="1">

                <div class="field-group">
                    <label class="field-label">Username</label>
                    <div class="input-wrap">
                        <span class="input-prefix"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="field-input"
                               placeholder="Masukkan username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               required autofocus>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Password</label>
                    <div class="input-wrap">
                        <span class="input-prefix"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="passwordField"
                               class="field-input" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" name="login" class="btn-login" id="submitBtn">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>
        </div>
        <div class="login-footer">© 2026 PerpusAdmin · All rights reserved</div>
    </div>
    <script>
    function togglePassword() {
        const field = document.getElementById('passwordField');
        const icon  = document.getElementById('eyeIcon');
        if (field.type === 'password') { field.type = 'text'; icon.className = 'bi bi-eye-slash'; }
        else { field.type = 'password'; icon.className = 'bi bi-eye'; }
    }
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
    });
    </script>
</body>
</html>