<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - Parkir App</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e1e2f 0%, #3a3a5a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-container { width: 100%; max-width: 450px; padding: 15px; }
        .card { border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
        .card-header { background: #212529 !important; padding: 25px; border: none; }
        .form-control { border-radius: 10px; padding: 12px 15px; background-color: #fdfdfd; }
        .btn-dark { border-radius: 10px; padding: 12px; font-weight: 600; background: #212529; }
        .toggle-link { color: #212529; text-decoration: none; font-weight: 600; }
        .icon-input { position: relative; }
        .icon-input i { position: absolute; right: 15px; top: 42px; color: #aaa; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card shadow" id="loginForm">
        <div class="card-header text-white text-center">
            <i class="fas fa-parking fa-2x mb-2"></i>
            <h4>Smart Parking System</h4>
            <p class="small mb-0">Silakan login untuk mengakses sistem</p>
        </div>
        <div class="card-body p-4">
            <form action="<?= BASE_URL; ?>AuthController/login" method="POST">
                <div class="mb-3 icon-input">
                    <label class="form-label small text-muted">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    <i class="fas fa-user"></i>
                </div>
                <div class="mb-4 icon-input">
                    <label class="form-label small text-muted">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-lock"></i>
                </div>
                <button type="submit" class="btn btn-dark w-100 mb-3">
                    Masuk Ke Sistem <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
            </form>
            <div class="text-center small">
                Belum punya akun? <a href="javascript:void(0)" onclick="toggleForm()" class="toggle-link">Daftar Akun Baru</a>
            </div>
        </div>
    </div>

    <div class="card shadow d-none" id="registerForm">
        <div class="card-header text-white text-center bg-primary">
            <i class="fas fa-user-plus fa-2x mb-2"></i>
            <h4>Registrasi Akun</h4>
        </div>
        <div class="card-body p-4">
            <form action="<?= BASE_URL; ?>AuthController/register" method="POST">
                <div class="mb-3">
                    <label class="form-label small text-muted">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Dava Rizky" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Username baru" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small text-muted">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 mb-3">
                    Daftar Sekarang <i class="fas fa-check-circle ms-2"></i>
                </button>
            </form>
            <div class="text-center small">
                Sudah punya akun? <a href="javascript:void(0)" onclick="toggleForm()" class="toggle-link">Kembali Login</a>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleForm() {
        document.getElementById('loginForm').classList.toggle('d-none');
        document.getElementById('registerForm').classList.toggle('d-none');
    }
</script>
</body>
</html>