<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();
if ($_SESSION['role'] === 'admin') {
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
            $stmt = $mysqli->prepare('INSERT INTO complaints (user_id, kategori_id, judul, deskripsi, foto, status) VALUES (?, ?, ?, ?, ?, "pending")');
            $stmt->bind_param('iisss', $_SESSION['user_id'], $kategori_id, $judul, $deskripsi, $filename);
            $stmt->execute();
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
    <title>Buat Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><h1>Buat Pengaduan</h1></section>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-card form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Judul Pengaduan<input type="text" name="judul" value="<?= e($_POST['judul'] ?? '') ?>" maxlength="150" required></label>
        <label>Kategori
            <select name="kategori_id" required>
                <option value="">Pilih kategori</option>
                <?php while ($item = $categories->fetch_assoc()):
                    $selected = (int) ($_POST['kategori_id'] ?? 0) === (int) $item['id'];
                ?>
                    <option value="<?= (int) $item['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($item['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </label>
        <label>Deskripsi<textarea name="deskripsi" rows="6" required><?= e($_POST['deskripsi'] ?? '') ?></textarea></label>
        <label>Foto Bukti (JPG/PNG, maks. 2 MB)<input type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
            <a class="btn btn-secondary" href="dashboard.php">Batal</a>
        </div>
    </form>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
