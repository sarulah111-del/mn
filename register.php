<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: shop.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        // Di produksi: simpan ke database
        // $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        // $hash = password_hash($password, PASSWORD_DEFAULT);
        // $stmt->bind_param("sss", $nama, $email, $hash);
        // $stmt->execute();

        $success = 'Pendaftaran berhasil! Silakan masuk.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NusaBeli — Daftar</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-layout">
  <div class="login-visual">
    <div class="brand-logo">NusaBeli</div>
    <div class="brand-tagline">Belanja terpercaya</div>
    <div class="login-visual-headline">Bergabung<br>bersama kami</div>
    <p class="login-visual-sub">Daftarkan diri dan nikmati pengalaman belanja terbaik dari seluruh nusantara.</p>
    <div class="visual-dots">
      <div class="dot"></div>
      <div class="dot active"></div>
      <div class="dot"></div>
    </div>
  </div>

  <div class="login-form-area">
    <div class="login-box">
      <h1 class="login-welcome">Buat akun baru</h1>
      <p class="login-subtitle">Isi data diri kamu di bawah ini</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <?= htmlspecialchars($success) ?>
          <a href="index.php" style="color:inherit; font-weight:600; margin-left:4px;">Masuk →</a>
        </div>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="form-group">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama"
            placeholder="Nama kamu"
            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required />
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email"
            placeholder="nama@email.com"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required />
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password"
            placeholder="Minimal 6 karakter" required />
        </div>

        <div class="form-group">
          <label for="confirm">Konfirmasi Kata Sandi</label>
          <input type="password" id="confirm" name="confirm"
            placeholder="Ulangi kata sandi" required />
        </div>

        <button type="submit" class="btn-login" style="margin-top:8px;">Daftar Sekarang</button>
      </form>

      <p class="register-link">
        Sudah punya akun? <a href="index.php">Masuk di sini</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
