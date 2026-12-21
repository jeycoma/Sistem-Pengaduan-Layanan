<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

verify_csrf();
$id = (int) ($_POST['id'] ?? 0);

if ($_SESSION['role'] === 'admin') {
    $stmt = $mysqli->prepare('SELECT foto FROM complaints WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        $delete = $mysqli->prepare('DELETE FROM complaints WHERE id = ?');
        $delete->bind_param('i', $id);
        $delete->execute();
    }
} else {
    $stmt = $mysqli->prepare('SELECT foto FROM complaints WHERE id = ? AND user_id = ? AND status = "pending"');
    $stmt->bind_param('ii', $id, $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        $delete = $mysqli->prepare('DELETE FROM complaints WHERE id = ? AND user_id = ?');
        $delete->bind_param('ii', $id, $_SESSION['user_id']);
        $delete->execute();
    }
}

if (!empty($row)) {
    if ($row['foto']) {
        $path = dirname(__DIR__) . '/assets/uploads/' . $row['foto'];
        if (is_file($path)) {
            unlink($path);
        }
    }
}
redirect('dashboard.php');
