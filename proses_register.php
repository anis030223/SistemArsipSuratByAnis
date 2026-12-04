<?php
include "koneksi.php";

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
$konfirmasi_pass = $_POST['konfirmasi_password'] ?? '';

if (empty($nama) || empty($email) || empty($pass) || empty($konfirmasi_pass)) {
    echo "<script>alert('Semua kolom wajib diisi!'); window.location='register.html';</script>";
    exit;
}

if ($pass !== $konfirmasi_pass) {
    echo "<script>alert('Password dan konfirmasi password tidak sama!'); window.location='register.html';</script>";
    exit;
}

$cek = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo "<script>alert('Email sudah terdaftar! Langsung login aja.'); window.location='login.html';</script>";
    exit;
}
$cek->close();

// Buat username otomatis dari bagian depan email
$dasar_username = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', explode('@', $email)[0]));
if (empty($dasar_username)) {
    $dasar_username = 'user';
}

$username = $dasar_username;
$counter = 1;
while (true) {
    $cek_user = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
    $cek_user->bind_param("s", $username);
    $cek_user->execute();
    if ($cek_user->get_result()->num_rows === 0) {
        $cek_user->close();
        break;
    }
    $cek_user->close();
    $username = $dasar_username . $counter;
    $counter++;
}

$password = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare("INSERT INTO users (nama, nama_lengkap, username, email, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $nama, $username, $email, $password);

if ($stmt->execute()) {
    echo "<script>alert('Berhasil daftar! Username kamu: " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . ". Silakan login.'); window.location='login.html';</script>";
    exit;
} else {
    echo "Gagal daftar: " . $koneksi->error;
}
?>