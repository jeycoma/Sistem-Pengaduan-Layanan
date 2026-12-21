<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password_hash = password_hash('password', PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare(
        'INSERT INTO users (nama, username, password, role)
         VALUES ("Administrator", "admin", ?, "admin")
         ON DUPLICATE KEY UPDATE nama = "Administrator", password = VALUES(password), role = "admin"'
    );
    $stmt->bind_param('s', $password_hash);

    if ($stmt->execute()) {
        $message = 'Akun admin berhasil diatur ulang. Username: admin, Password: password.';
    } else {
        $error = 'Akun admin gagal diatur ulang.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Akun Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="auth-page">
    <section class="auth-card">
        <h1>Reset Akun Admin</h1>
        <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <p>Utilitas lokal ini mengatur ulang akun demo menjadi:</p>
            <ul>
                <li>Username: <strong>admin</strong></li>
                <li>Password: <strong>password</strong></li>
            </ul>
            <button type="submit" class="btn btn-primary">Reset Sekarang</button>
            <a class="btn btn-secondary" href="auth/login.php">Kembali ke Login</a>
        </form>
    </section>
</main>
</body>
</html>
