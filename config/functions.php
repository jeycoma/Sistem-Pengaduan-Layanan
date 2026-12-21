<?php
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function base_url(): string
{
    $path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $depth = substr_count(trim($path, '/'), '/');
    $root = str_repeat('../', max(0, $depth));
    return $root;
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('../auth/login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        redirect('../pages/dashboard.php');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
}

function upload_evidence(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [true, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload gagal diproses.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [false, 'Ukuran gambar maksimal 2 MB.'];
    }

    $allowed = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
    ];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($file['tmp_name']);

    if (!isset($allowed[$extension]) || $allowed[$extension] !== $mime) {
        return [false, 'Bukti harus berupa gambar JPG atau PNG.'];
    }

    $directory = dirname(__DIR__) . '/assets/uploads';
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        return [false, 'Gambar gagal disimpan.'];
    }
    return [true, $filename];
}
