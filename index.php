<?php
require_once 'includes/config.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: shop.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Mohon isi email dan kata sandi.';
    } else {
        // Cari user (ganti dengan query DB di produksi)
        $found = false;
        foreach ($DEMO_USERS as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['user'] = [
                    'email' => $user['email'],
                    'nama'  => $user['nama'],
                ];
                $found = true;
                break;
            }
        }

        if ($found) {
            header('Location: shop.php');
            exit;
        } else {
            $error = 'Email atau kata sandi salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NusaBeli — Masuk</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-layout">
  <!-- Panel Kiri: Visual -->
  <div class="login-visual">
    <div class="brand-logo">NusaBeli</div>
    <div class="brand-tagline">Belanja terpercaya</div>
    <div class="login-visual-headline">Ribuan produk<br>untuk kebutuhanmu</div>
    <p class="login-visual-sub">Temukan produk terbaik dari seluruh nusantara dengan harga terjangkau dan pengiriman cepat.</p>
    <div class="visual-dots">
      <div class="dot active"></div>
      <div class="dot"></div>
      <div class="dot"></div>
    </div>
  </div>

  <!-- Panel Kanan: Form Login -->
  <div class="login-form-area">
    <div class="login-box">
      <h1 class="login-welcome">Selamat datang!</h1>
      <p class="login-subtitle">Masuk ke akun NusaBeli kamu</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="index.php">
        <div class="form-group">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="nama@email.com"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
          />
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan kata sandi"
            required
          />
        </div>

        <div class="form-options">
          <label class="checkbox-label">
            <input type="checkbox" name="remember"> Ingat saya
          </label>
          <a href="#" class="forgot-link">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="btn-login">Masuk</button>
      </form>

      <div class="divider"><span>atau</span></div>

      <button class="social-btn" type="button">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
          <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
          <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
          <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
          <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
        </svg>
        Lanjutkan dengan Google
      </button>

      <p class="register-link">
        Belum punya akun? <a href="register.php">Daftar sekarang</a>
      </p>

      <!-- Hint akun demo -->
      <div style="margin-top:20px; padding:12px 16px; background:#FAF8F3; border:1px solid #E8DDD0; border-radius:10px; font-size:12px; color:#8A7B6F; line-height:1.8;">
        <strong style="color:#3D2B1F;">Akun Demo:</strong><br>
        📧 user@nusabeli.com / 🔑 12345<br>
        📧 admin@nusabeli.com / 🔑 admin123
      </div>
    </div>
  </div>
</div>

</body>
</html>
