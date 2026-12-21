<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['status'] ?? '');
$category = (int) ($_GET['kategori'] ?? 0);

$where = [];
$params = [];
$types = '';
if ($_SESSION['role'] !== 'admin') {
    $where[] = 'p.user_id = ?';
    $params[] = $_SESSION['user_id'];
    $types .= 'i';
}
if ($search !== '') {
    $where[] = '(p.judul LIKE ? OR p.deskripsi LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $types .= 'ss';
}
if (in_array($filter, ['pending', 'diproses', 'selesai'], true)) {
    $where[] = 'p.status = ?';
    $params[] = $filter;
    $types .= 's';
}
if ($category > 0) {
    $where[] = 'p.kategori_id = ?';
    $params[] = $category;
    $types .= 'i';
}
$sql = 'SELECT p.*, k.nama AS kategori, u.nama AS pelapor
        FROM complaints p
        JOIN categories k ON k.id = p.kategori_id
        JOIN users u ON u.id = p.user_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY p.created_at DESC';
$stmt = $mysqli->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$complaints = $stmt->get_result();

$categories = $mysqli->query('SELECT id, nama FROM categories ORDER BY nama');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>Daftar Pengaduan</h1>
        </div>
        <?php if ($_SESSION['role'] !== 'admin'): ?>
            <a class="btn btn-primary" href="tambah.php">+ Buat Pengaduan</a>
        <?php endif; ?>
    </section>

    <form method="get" class="filter-bar">
        <input type="search" name="q" placeholder="Cari judul atau deskripsi..." value="<?= e($search) ?>">
        <select name="status">
            <option value="">Semua status</option>
            <?php foreach (['pending' => 'Pending', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $filter === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <select name="kategori">
            <option value="0">Semua kategori</option>
            <?php while ($item = $categories->fetch_assoc()): ?>
                <option value="<?= (int) $item['id'] ?>" <?= $category === (int) $item['id'] ? 'selected' : '' ?>><?= e($item['nama']) ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <section class="card-grid" aria-label="Daftar pengaduan">
        <?php if ($complaints->num_rows === 0): ?>
            <p class="empty-state">Belum ada pengaduan yang sesuai.</p>
        <?php endif; ?>
        <?php while ($item = $complaints->fetch_assoc()):
            $detail_url = 'kelola.php?id=' . (int) $item['id'];
        ?>
            <article class="card">
                <div class="card-top">
                    <span class="badge"><?= e($item['kategori']) ?></span>
                    <span class="status status-<?= e($item['status']) ?>"><?= ucfirst(e($item['status'])) ?></span>
                </div>
                <h2><?= e($item['judul']) ?></h2>
                <p><?= e(mb_strimwidth($item['deskripsi'], 0, 120, '...')) ?></p>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <small>Pelapor: <?= e($item['pelapor']) ?></small>
                <?php endif; ?>
                <div class="card-actions">
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a class="btn btn-secondary" href="<?= $detail_url ?>">Kelola</a>
                        <form method="post" action="hapus.php" onsubmit="return confirm('Hapus pengaduan ini sebagai admin?')">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-secondary" href="<?= $detail_url ?>">Detail</a>
                        <?php if ($item['status'] === 'pending'): ?>
                            <a class="btn btn-secondary" href="edit.php?id=<?= (int) $item['id'] ?>">Edit</a>
                            <form method="post" action="hapus.php" onsubmit="return confirm('Hapus pengaduan ini?')">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endwhile; ?>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
