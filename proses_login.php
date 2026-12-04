<?php
session_start();
include 'koneksi.php';

if (!isset($_POST['email'], $_POST['password'])) {
    echo "<script>alert('Email / Password wajib diisi!'); window.location='login.html';</script>";
    exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $koneksi->prepare("SELECT * FROM users WHERE email = ?");
if(!$stmt){
    echo "Error query: " . $koneksi->error;
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data) {
    $cocok = false;
    if (password_verify($password, $data['password'])) {
        $cocok = true;
    } elseif ($data['password'] === $password) {
        $cocok = true;
        $hashBaru = password_hash($password, PASSWORD_DEFAULT);
        $up = $koneksi->prepare("UPDATE users SET password = ? WHERE email = ?");
        $up->bind_param("ss", $hashBaru, $email);
        $up->execute();
        $up->close();
    }

    if ($cocok) {
        $nama = $data['nama_lengkap'] ?? $data['nama'] ?? $data['email'] ?? '';
        if (empty($nama)) $nama = $email;

        $_SESSION['login'] = true;
        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $data['email'];
        $_SESSION['user_id'] = $data['id'] ?? null;

        $namaJS = json_encode($nama);
        $emailJS = json_encode($data['email']);
        echo "<script>
            localStorage.setItem('nama_lengkap', $namaJS);
            localStorage.setItem('email', $emailJS);
            window.location='index.php';
        </script>";
        exit;
    }
}

echo "<script>alert('Email / Password salah!'); window.location='login.html';</script>";
exit;
?>