<?php
// avatar.php
if (!isset($koneksi)) {
  include_once 'koneksi.php';
}

$avatar_user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;
$avatar_nama = $_SESSION['nama'] ?? 'Administrator';
$avatar_foto = $_SESSION['foto'] ?? '';

if ($avatar_user_id && isset($koneksi)) {
  $id_aman = mysqli_real_escape_string($koneksi, $avatar_user_id);

  $q_avatar = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id_aman' LIMIT 1");
  if (!$q_avatar || mysqli_num_rows($q_avatar) == 0) {
    $q_avatar = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$id_aman' LIMIT 1");
  }

  if ($q_avatar && $row_avatar = mysqli_fetch_assoc($q_avatar)) {
    $avatar_nama = $row_avatar['nama'] ?? $row_avatar['nama_lengkap'] ?? $avatar_nama;
    $avatar_foto = $row_avatar['foto'] ?? '';

    $_SESSION['nama'] = $avatar_nama;
    $_SESSION['foto'] = $avatar_foto;
  }
}

$avatar_bersih = trim($avatar_nama);
$avatar_inisial = strtoupper(substr($avatar_bersih, 0, 2)) ?: 'AD';
?>

<div class="profile" id="profileBtn">
  <div
    class="avatar"
    id="headerAvatar"
    <?php if (!empty($avatar_foto)): ?>
      style="background-image:url('<?= htmlspecialchars($avatar_foto, ENT_QUOTES, 'UTF-8'); ?>')"
    <?php endif; ?>
  >
    <?php if (empty($avatar_foto)): ?>
      <?= htmlspecialchars($avatar_inisial, ENT_QUOTES, 'UTF-8'); ?>
    <?php endif; ?>
  </div>
  <div class="profile-info">
    <strong id="headerName"><?= htmlspecialchars($avatar_nama, ENT_QUOTES, 'UTF-8'); ?></strong>
    <span>Admin Sistem</span>
  </div>
  <i class="fa-solid fa-chevron-down"></i>
  <div class="profile-dropdown" id="profileDropdown">
    <a href="pengaturan.php">Pengaturan</a>
    <a href="logout.php">Logout</a>
  </div>
</div>