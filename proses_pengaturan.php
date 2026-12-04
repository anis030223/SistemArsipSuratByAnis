<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.html");
  exit;
}

include 'koneksi.php';

$user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;
if (!$user_id) {
  header("Location: pengaturan.php?error=" . urlencode("ID user tidak ditemukan."));
  exit;
}

$id_aman = mysqli_real_escape_string($koneksi, $user_id);

// Tentukan tabel mana yang dipakai (users atau admin)
$tabel = 'users';
$q = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id_aman' LIMIT 1");
if (!$q || mysqli_num_rows($q) == 0) {
  $tabel = 'admin';
  $q = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$id_aman' LIMIT 1");
}

if (!$q || mysqli_num_rows($q) == 0) {
  header("Location: pengaturan.php?error=" . urlencode("Data akun tidak ditemukan."));
  exit;
}

$user_data = mysqli_fetch_assoc($q);

// 1. Validasi Nama
$nama_baru = trim($_POST['nama'] ?? '');
if ($nama_baru === '') {
  header("Location: pengaturan.php?error=" . urlencode("Nama tidak boleh kosong."));
  exit;
}
$nama_aman = mysqli_real_escape_string($koneksi, $nama_baru);

$updates = ["nama='$nama_aman'"];

// 2. Proses Ganti Password (jika diisi)
$old_password = $_POST['old_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($old_password !== '' || $new_password !== '' || $confirm_password !== '') {
  if ($old_password === '' || $new_password === '' || $confirm_password === '') {
    header("Location: pengaturan.php?error=" . urlencode("Lengkapi password lama, password baru, dan konfirmasi password."));
    exit;
  }

  if (strlen($new_password) < 4) {
    header("Location: pengaturan.php?error=" . urlencode("Password baru minimal 4 karakter."));
    exit;
  }

  if ($new_password !== $confirm_password) {
    header("Location: pengaturan.php?error=" . urlencode("Konfirmasi password baru tidak cocok."));
    exit;
  }

  $password_db = $user_data['password'] ?? '';
  $password_valid = false;

  // Cek password hash modern (password_hash) maupun MD5/plain jika aplikasi lama masih memakainya
  if (password_verify($old_password, $password_db)) {
    $password_valid = true;
  } elseif (md5($old_password) === $password_db || $old_password === $password_db) {
    $password_valid = true;
  }

  if (!$password_valid) {
    header("Location: pengaturan.php?error=" . urlencode("Password lama salah."));
    exit;
  }

  $password_hash_baru = password_hash($new_password, PASSWORD_DEFAULT);
  $password_aman = mysqli_real_escape_string($koneksi, $password_hash_baru);
  $updates[] = "password='$password_aman'";
}

// 3. Proses Foto Profil (Hapus atau Upload Baru)
$foto_lama = $user_data['foto'] ?? '';
$hapus_foto = isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1';
$foto_baru_path = $foto_lama;

$folder_upload = 'uploads/profil/';
if (!is_dir($folder_upload)) {
  mkdir($folder_upload, 0777, true);
}

if ($hapus_foto) {
  if (!empty($foto_lama) && file_exists($foto_lama)) {
    @unlink($foto_lama);
  }
  $foto_baru_path = '';
} elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
  $tmp_name = $_FILES['foto']['tmp_name'];
  $nama_asli = $_FILES['foto']['name'];
  $ukuran = $_FILES['foto']['size'];
  $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
  $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

  if (!in_array($ekstensi, $allowed_ext)) {
    header("Location: pengaturan.php?error=" . urlencode("Format foto harus JPG, JPEG, PNG, GIF, atau WEBP."));
    exit;
  }

  if ($ukuran > 2 * 1024 * 1024) { // Maksimal 2MB
    header("Location: pengaturan.php?error=" . urlencode("Ukuran foto maksimal 2MB."));
    exit;
  }

  $nama_file_unik = 'profil_' . $user_id . '_' . time() . '.' . $ekstensi;
  $tujuan = $folder_upload . $nama_file_unik;

  if (!move_uploaded_file($tmp_name, $tujuan)) {
    header("Location: pengaturan.php?error=" . urlencode("Gagal mengupload file foto."));
    exit;
  }

  // Hapus file foto lama jika ada dan berbeda
  if (!empty($foto_lama) && $foto_lama !== $tujuan && file_exists($foto_lama)) {
    @unlink($foto_lama);
  }

  $foto_baru_path = $tujuan;
}

$foto_aman = mysqli_real_escape_string($koneksi, $foto_baru_path);
$updates[] = "foto='$foto_aman'";

// 4. Eksekusi UPDATE ke Database
$sql_update = "UPDATE $tabel SET " . implode(', ', $updates) . " WHERE id='$id_aman' LIMIT 1";
if (!mysqli_query($koneksi, $sql_update)) {
  header("Location: pengaturan.php?error=" . urlencode("Gagal menyimpan perubahan ke database."));
  exit;
}

// 5. Sinkronkan Session
$_SESSION['nama'] = $nama_baru;
$_SESSION['foto'] = $foto_baru_path;

header("Location: pengaturan.php?pesan=" . urlencode("Pengaturan akun berhasil diperbarui."));
exit;