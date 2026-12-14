<?php
require 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$mode    = (($_GET['mode'] ?? 'login') === 'register') ? 'register' : 'login';
$error   = '';
$sukses  = '';
$nilai   = ['nama' => '', 'email' => ''];

/* ---------- BUAT REGISTRASI NYA ---------- */
if (isset($_POST['register'])) {
    $mode  = 'register';
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $nilai = ['nama' => $nama, 'email' => $email];

    if ($nama === '' || $email === '' || $pass === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($nama) > 50) {
        $error = 'Nama maksimal 50 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE nama = ?');
        mysqli_stmt_bind_param($cek, 's', $nama);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = 'Nama sudah terdaftar, gunakan nama lain.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);
            if (mysqli_stmt_execute($stmt)) {
                $sukses = 'Registrasi berhasil. Silakan masuk dengan akun Anda.';
                $mode   = 'login';
                $nilai  = ['nama' => $nama, 'email' => ''];
            } else {
                $error = 'Registrasi gagal, coba lagi.';
            }
        }
    }
}

/* ---------- MASUP KE LOGIN ---------- */
if (isset($_POST['login'])) {
    $mode = 'login';
    $nama = trim($_POST['nama'] ?? '');
    $pass = $_POST['password'] ?? '';
    $nilai['nama'] = $nama;

    if ($nama === '' || $pass === '') {
        $error = 'Nama dan password wajib diisi.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT id, nama, password FROM users WHERE nama = ?');
        mysqli_stmt_bind_param($stmt, 's', $nama);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id_user, $nama_user, $hash_user);

        if (mysqli_stmt_fetch($stmt) && password_verify($pass, $hash_user)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id_user;
            $_SESSION['nama']    = $nama_user;
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Nama atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $mode === 'register' ? 'Registrasi' : 'Login' ?> - SIM-LAB</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-auth">
  <main class="auth-wrap">
    <aside class="auth-panel">
      <div class="pill pill-brand"><img src="assets/logo-simlab.svg" alt="Logo SIM-LAB" width="30" height="30"><strong>SIM-LAB</strong></div>
      <div class="auth-isi">
        <h1>Alat lab tercatat rapi.</h1>
        <p>Catat peminjaman proyektor, router, multimeter, dan perangkat praktikum lain di <?= e(NAMA_LAB) ?>.</p>
      </div>
      <div class="auth-fitur">
        <div class="fitur"><?= ikon('box') ?><strong>Stok tercatat</strong><span>Jumlah unit tiap alat terpantau.</span></div>
        <div class="fitur"><?= ikon('check') ?><strong>Kondisi terpantau</strong><span>Tandai alat yang perlu kalibrasi.</span></div>
      </div>
    </aside>

    <section class="auth-form">
      <p class="eyebrow">Portal autentikasi</p>
      <?php if ($mode === 'login'): ?>
      <h2>Masuk ke akunmu</h2>
      <p class="sub">Gunakan akun asisten laboratorium untuk mengelola data peminjaman.</p>
      <?php else: ?>
      <h2>Buat akun asisten</h2>
      <p class="sub">Daftar sekali, lalu masuk untuk mencatat peminjaman alat.</p>
      <?php endif; ?>

      <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
      <?php if ($sukses !== ''): ?><div class="alert alert-sukses"><?= e($sukses) ?></div><?php endif; ?>

      <?php if ($mode === 'login'): ?>
      <form action="auth.php" method="POST">
        <fieldset>
          <legend>Form Login</legend>
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" value="<?= e($nilai['nama']) ?>" required>
          <label for="password">Kata sandi</label>
          <div class="kolom-sandi">
            <input type="password" id="password" name="password" required>
            <button type="button" class="tombol-mata" data-lihat-password="password" aria-label="Tampilkan password"><?= ikon('eye') ?></button>
          </div>
          <button type="submit" name="login" class="btn btn-gelap btn-penuh"><?= ikon('arrow') ?>Masuk ke SIM-LAB</button>
        </fieldset>
      </form>
      <div class="auth-alih"><span>Khusus asisten laboratorium</span><span>Belum punya akun? <a href="auth.php?mode=register">Daftar</a></span></div>

      <?php else: ?>
      <form action="auth.php?mode=register" method="POST">
        <fieldset>
          <legend>Form Registrasi</legend>
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" value="<?= e($nilai['nama']) ?>" required>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= e($nilai['email']) ?>" required>
          <label for="password">Kata sandi (minimal 6 karakter)</label>
          <div class="kolom-sandi">
            <input type="password" id="password" name="password" required>
            <button type="button" class="tombol-mata" data-lihat-password="password" aria-label="Tampilkan password"><?= ikon('eye') ?></button>
          </div>
          <button type="submit" name="register" class="btn btn-gelap btn-penuh"><?= ikon('arrow') ?>Daftar akun</button>
        </fieldset>
      </form>
      <div class="auth-alih"><span>Khusus asisten laboratorium</span><span>Sudah punya akun? <a href="auth.php">Masuk</a></span></div>
      <?php endif; ?>
    </section>
  </main>
  <script src="script.js"></script>
</body>
</html>
