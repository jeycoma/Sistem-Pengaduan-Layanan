<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $mysqli->prepare('SELECT p.*, k.nama AS kategori, u.nama AS pelapor, u.username
                          FROM complaints p
                          JOIN categories k ON k.id = p.kategori_id
                          JOIN users u ON u.id = p.user_id
                          WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$complaint = $stmt->get_result()->fetch_assoc();
if (!$complaint || ($_SESSION['role'] !== 'admin' && $complaint['user_id'] != $_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['role'] === 'admin') {
    verify_csrf();
    $status = $_POST['status'] ?? '';
    $tanggapan = trim($_POST['tanggapan'] ?? '');
    if (!in_array($status, ['pending', 'diproses', 'selesai'], true)) {
        $error = 'Status tidak valid.';
    } else {
        $mysqli->begin_transaction();
        try {
            $update = $mysqli->prepare('UPDATE complaints SET status = ? WHERE id = ?');
            $update->bind_param('si', $status, $id);
            $update->execute();

            $response = $mysqli->prepare('INSERT INTO responses (complaint_id, admin_id, tanggapan) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE tanggapan = VALUES(tanggapan), updated_at = CURRENT_TIMESTAMP');
            $response->bind_param('iis', $id, $_SESSION['user_id'], $tanggapan);
            $response->execute();
            $mysqli->commit();
            $success = 'Status dan tanggapan berhasil diperbarui.';
            $complaint['status'] = $status;
        } catch (Throwable $exception) {
            $mysqli->rollback();
            $error = 'Data gagal diperbarui.';
        }
    }
}

$response_stmt = $mysqli->prepare('SELECT tanggapan FROM responses WHERE complaint_id = ?');
$response_stmt->bind_param('i', $id);
$response_stmt->execute();
$response_row = $response_stmt->get_result()->fetch_assoc();
$tanggapan = $response_row['tanggapan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><h1>Detail Pengaduan</h1></section>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <article class="detail-card">
        <div class="card-top">
            <span class="badge"><?= e($complaint['kategori']) ?></span>
            <span class="status status-<?= e($complaint['status']) ?>"><?= ucfirst(e($complaint['status'])) ?></span>
        </div>
        <h2><?= e($complaint['judul']) ?></h2>
        <p class="detail-meta">Pelapor: <?= e($complaint['pelapor']) ?> (@<?= e($complaint['username']) ?>)</p>
        <p><?= nl2br(e($complaint['deskripsi'])) ?></p>
        <?php if ($complaint['foto']): ?>
            <figure>
                <img src="../assets/uploads/<?= e(rawurlencode($complaint['foto'])) ?>" alt="Bukti pengaduan">
            </figure>
        <?php endif; ?>
    </article>

    <?php if ($tanggapan): ?>
        <section class="form-card">
            <h2>Tanggapan Admin</h2>
            <p><?= nl2br(e($tanggapan)) ?></p>
        </section>
    <?php endif; ?>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <form method="post" class="form-card form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <h2>Kelola Pengaduan</h2>
            <label>Status
                <select name="status">
                    <?php foreach (['pending' => 'Pending', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $complaint['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tanggapan Admin<textarea name="tanggapan" rows="5"><?= e($tanggapan) ?></textarea></label>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
        <form method="post" action="hapus.php" class="form-card" onsubmit="return confirm('Hapus pengaduan ini sebagai admin?')">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int) $complaint['id'] ?>">
            <button type="submit" class="btn btn-danger">Hapus Pengaduan</button>
        </form>
    <?php endif; ?>
    <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
