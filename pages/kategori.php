<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_admin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'create' && $nama !== '') {
        $stmt = $mysqli->prepare('INSERT INTO categories (nama) VALUES (?)');
        $stmt->bind_param('s', $nama);
        $stmt->execute();
        $success = 'Kategori berhasil ditambahkan.';
    } elseif ($action === 'update' && $id > 0 && $nama !== '') {
        $stmt = $mysqli->prepare('UPDATE categories SET nama = ? WHERE id = ?');
        $stmt->bind_param('si', $nama, $id);
        $stmt->execute();
        $success = 'Kategori berhasil diperbarui.';
    } elseif ($action === 'delete' && $id > 0) {
        $check = $mysqli->prepare('SELECT id FROM complaints WHERE kategori_id = ? LIMIT 1');
        $check->bind_param('i', $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'Kategori tidak dapat dihapus karena masih digunakan.';
        } else {
            $stmt = $mysqli->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $success = 'Kategori berhasil dihapus.';
        }
    } else {
        $error = 'Data kategori tidak valid.';
    }
}
$categories = $mysqli->query('SELECT id, nama FROM categories ORDER BY nama');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><h1>Kelola Kategori</h1></section>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="filter-bar">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <input type="text" name="nama" placeholder="Nama kategori baru" required>
        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama Kategori</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while ($item = $categories->fetch_assoc()): ?>
                <tr>
                    <td>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <input type="text" name="nama" value="<?= e($item['nama']) ?>" required>
                            <button type="submit" class="btn btn-secondary">Update</button>
                        </form>
                    </td>
                    <td class="table-actions">
                        <form method="post" onsubmit="return confirm('Hapus kategori ini?')">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
