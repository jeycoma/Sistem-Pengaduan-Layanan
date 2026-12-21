<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();
if ($_SESSION['role'] === 'admin') {
    redirect('dashboard.php');
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = $mysqli->prepare('SELECT * FROM complaints WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$complaint = $stmt->get_result()->fetch_assoc();
if (!$complaint || $complaint['status'] !== 'pending') {
    redirect('dashboard.php');
}

$error = '';
$categories = $mysqli->query('SELECT id, nama FROM categories ORDER BY nama');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kategori_id = (int) ($_POST['kategori_id'] ?? 0);

    if ($judul === '' || $deskripsi === '' || $kategori_id <= 0) {
        $error = 'Judul, kategori, dan deskripsi wajib diisi.';
    } else {
        [$ok, $filename] = upload_evidence($_FILES['foto'] ?? []);
        if (!$ok) {
            $error = $filename;
        } else {
            if ($filename !== null) {
                $foto = $filename;
            } else {
                $foto = $complaint['foto'];
            }
            $update = $mysqli->prepare('UPDATE complaints SET kategori_id = ?, judul = ?, deskripsi = ?, foto = ? WHERE id = ? AND user_id = ?');
            $update->bind_param('isssii', $kategori_id, $judul, $deskripsi, $foto, $id, $_SESSION['user_id']);
            $update->execute();
            if ($filename !== null && $complaint['foto']) {
                $old_path = dirname(__DIR__) . '/assets/uploads/' . $complaint['foto'];
                if (is_file($old_path)) {
                    unlink($old_path);
                }
            }
            redirect('dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><h1>Edit Pengaduan</h1></section>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-card form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Judul Pengaduan<input type="text" name="judul" value="<?= e($_POST['judul'] ?? $complaint['judul']) ?>" maxlength="150" required></label>
        <label>Kategori
            <select name="kategori_id" required>
                <?php while ($item = $categories->fetch_assoc()):
                    $selected = (int) ($_POST['kategori_id'] ?? $complaint['kategori_id']) === (int) $item['id'];
                ?>
                    <option value="<?= (int) $item['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($item['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </label>
        <label>Deskripsi<textarea name="deskripsi" rows="6" required><?= e($_POST['deskripsi'] ?? $complaint['deskripsi']) ?></textarea></label>
        <?php if ($complaint['foto']): ?>
            <p>Bukti saat ini: <a href="../assets/uploads/<?= e(rawurlencode($complaint['foto'])) ?>" target="_blank">Lihat gambar</a></p>
        <?php endif; ?>
        <label>Ganti Foto Bukti (opsional)<input type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a class="btn btn-secondary" href="dashboard.php">Batal</a>
        </div>
    </form>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
