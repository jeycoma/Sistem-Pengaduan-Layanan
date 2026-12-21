<?php
require_once 'config/functions.php';
if (isset($_SESSION['user_id'])) {
    redirect('pages/dashboard.php');
}
$logo_files = ['logo-kampus.png', 'logo-kampus.jpg', 'logo-kampus.jpeg', 'logo-kampus.webp'];
$logo_name = null;
foreach ($logo_files as $file_name) {
    if (is_file(__DIR__ . '/assets/images/' . $file_name)) {
        $logo_name = $file_name;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Layanan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">
        <?php if ($logo_name): ?>
            <img class="campus-logo" src="assets/images/<?= e($logo_name) ?>" alt="Logo Kampus">
        <?php endif; ?>
        <span>Pengaduan Layanan</span>
    </a>
    <nav><a href="auth/login.php">Login</a><a href="auth/register.php">Daftar</a></nav>
</header>
<main>
    <section class="hero">
        <div>
            <p class="eyebrow">Layanan Akademik</p>
            <h1>Sampaikan pengaduan Anda dengan mudah</h1>
            <p>Laporkan kendala layanan kampus, lampirkan bukti, dan pantau perkembangan laporan secara online.</p>
            <a class="btn btn-primary" href="auth/register.php">Ajukan Pengaduan</a>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
