<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]{4,30}$/', $username)) {
        $error = 'Username 4-30 karakter dan hanya boleh huruf, angka, titik, garis bawah, atau strip.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $check = $mysqli->prepare('SELECT id FROM users WHERE username = ?');
        $check->bind_param('s', $username);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $mysqli->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, "mahasiswa")');
            $insert->bind_param('sss', $nama, $username, $hash);
            $insert->execute();
            $success = 'Registrasi berhasil. Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <h1>Daftar Akun</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Nama Lengkap<input type="text" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></label>
            <label>Username<input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
            <label>Password<input type="password" name="password" minlength="6" required></label>
            <label>Konfirmasi Password<input type="password" name="confirm_password" minlength="6" required></label>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>
        <p class="auth-link">Sudah punya akun? <a href="login.php">Login</a></p>
    </section>
</main>
</body>
</html>
