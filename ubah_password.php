<?php
session_start();
include 'koneksi.php';
header('Content-Type: application/json');

// Harus login dulu, kalau belum login ditolak
if (!isset($_SESSION['email'])) {
    echo json_encode(['ok' => false, 'msg' => 'Sesi habis, silakan login ulang!']);
    exit;
}

$email = $_SESSION['email'];
$old = $_POST['old'] ?? '';
$new = $_POST['new'] ?? '';

if (strlen($new) < 4) {
    echo json_encode(['ok' => false, 'msg' => 'Password baru minimal 4 karakter!']);
    exit;
}

// 1. Ambil password lama dari database arsipku -> tabel users
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo json_encode(['ok' => false, 'msg' => 'User tidak ditemukan!']);
    exit;
}

// 2. Cek Password Lama - bisa yang sudah di-hash ATAU yang masih polos
$cocok = false;
if (password_verify($old, $data['password'])) {
    $cocok = true;
} elseif ($data['password'] === $old) {
    $cocok = true;
}

if (!$cocok) {
    echo json_encode(['ok' => false, 'msg' => 'Password Lama salah!']);
    exit;
}

// 3. Simpan password baru dalam bentuk hash ke database
$hash = password_hash($new, PASSWORD_DEFAULT);
$up = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$up->bind_param("ss", $hash, $email);

if ($up->execute()) {
    echo json_encode(['ok' => true, 'msg' => 'Password berhasil diganti!']);
} else {
    echo json_encode(['ok' => false, 'msg' => 'Gagal simpan ke database!']);
}
?>