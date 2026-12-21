<?php
$role = $_SESSION['role'] ?? '';
$logo_files = ['logo-kampus.png', 'logo-kampus.jpg', 'logo-kampus.jpeg', 'logo-kampus.webp'];
$logo_name = null;
foreach ($logo_files as $file_name) {
    if (is_file(dirname(__DIR__) . '/assets/images/' . $file_name)) {
        $logo_name = $file_name;
        break;
    }
}
?>
<header class="site-header">
    <a class="brand" href="../pages/dashboard.php">
        <?php if ($logo_name): ?>
            <img class="campus-logo" src="../assets/images/<?= e($logo_name) ?>" alt="Logo Kampus">
        <?php endif; ?>
        <span>Pengaduan Layanan</span>
    </a>
    <nav aria-label="Navigasi utama">
        <a href="../pages/dashboard.php">Dashboard</a>
        <?php if ($role === 'admin'): ?>
            <a href="../pages/kategori.php">Kategori</a>
        <?php endif; ?>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>
