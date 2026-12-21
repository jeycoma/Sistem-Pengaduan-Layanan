<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('../pages/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare('SELECT id, nama, username, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        redirect('../pages/dashboard.php');
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <h1>Login</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Username<input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
            <label>Password<input type="password" name="password" required></label>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
        <p class="auth-link">Belum punya akun? <a href="register.php">Daftar</a></p>
        <p class="auth-link"><a href="../setup_admin.php">Reset akun admin demo</a></p>
    </section>
</main>
</body>
</html>
