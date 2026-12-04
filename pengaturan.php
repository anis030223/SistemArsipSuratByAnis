<?php
session_start();
if(!isset($_SESSION['login'])){ header("Location: login.html"); exit; }
$active = 'pengaturan';
include 'koneksi.php';

// Ambil data user yang login dari DB, biar yang tampil itu data beneran, bukan dari localStorage
$user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;
$nama_db = $_SESSION['nama'] ?? 'Administrator';
$foto_db = $_SESSION['foto'] ?? '';
$username_db = $_SESSION['username'] ?? '';

if($user_id){
  // Coba tabel users dulu, kalo gagal coba admin
  $q = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id' LIMIT 1");
  if(!$q || mysqli_num_rows($q)==0){
    $q = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$user_id' LIMIT 1");
  }
  if($q && $r=mysqli_fetch_assoc($q)){
    $nama_db = $r['nama'] ?? $r['nama_lengkap'] ?? $nama_db;
    $foto_db = $r['foto'] ?? '';
    $username_db = $r['username'] ?? $username_db;
    $_SESSION['nama']=$nama_db; $_SESSION['foto']=$foto_db;
  }
}
$pesan = $_GET['pesan'] ?? '';
$error = $_GET['error'] ?? '';
$inisial = strtoupper(substr(trim($nama_db),0,2)) ?: 'AD';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan - ARSIPKU</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{box-sizing:border-box} body{margin:0;overflow-x:hidden}
.sidebar{width:260px!important;flex-shrink:0}
.main-content{margin-left:260px!important;width:calc(100% - 260px)!important;padding:22px 24px!important}
.topbar{display:flex!important;justify-content:space-between!important;align-items:center!important}
.topbar-right{display:flex!important;gap:14px!important;margin-left:auto!important}
.welcome{display:flex!important;justify-content:space-between!important;align-items:center!important}
@media(max-width:900px){.main-content{margin-left:0!important;width:100%!important}}
.settings-area{margin-top:28px;display:grid;gap:18px}
.setting-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:22px 24px;display:flex;align-items:center;gap:20px}
.setting-icon{width:54px;height:54px;flex:0 0 54px;border-radius:14px;display:grid;place-items:center;color:#1e3a8a;background:#eff6ff;font-size:21px}
.setting-content{flex:1;min-width:0}.setting-content h2{margin:0 0 5px;font-size:17px}.setting-content p{margin:0 0 13px;color:#64748b;font-size:13px}
.setting-content input[type=text],.setting-content input[type=password]{width:100%;max-width:480px;padding:11px 13px;border:1px solid #dbe1ea;border-radius:8px;font:inherit;font-size:14px}
.pass-row{position:relative;max-width:480px;margin-bottom:10px}.pass-row input{padding-right:42px!important}
.eye-btn{position:absolute;right:8px;top:50%;transform:translateY(-50%);border:0;background:none;color:#64748b;cursor:pointer;width:30px;height:30px}
.photo-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.photo-preview,.photo-placeholder{width:58px;height:58px;border-radius:50%;object-fit:cover;border:2px solid #dbeafe}
.photo-placeholder{flex:0 0 58px;display:grid;place-items:center;background:#dbeafe;color:#1e3a8a;font-size:20px;font-weight:700}
.file-label{display:inline-flex;align-items:center;gap:8px;cursor:pointer;border:1px solid #cbd5e1;border-radius:8px;padding:10px 13px;font-size:13px;font-weight:600;background:#fff}
.file-label input{display:none}
.btn-hapus-foto{border:1px solid #fecaca;background:#fef2f2;color:#ef4444;border-radius:8px;padding:10px 13px;cursor:pointer;font-size:13px;font-weight:600}
.save-row{display:flex;justify-content:flex-end;gap:14px}
.save-btn{border:0;border-radius:9px;padding:12px 22px;cursor:pointer;background:#1e3a8a;color:#fff;font-weight:600}
.alert{padding:12px 16px;border-radius:10px;font-size:14px}
.alert-ok{background:#dcfce7;color:#166534}.alert-err{background:#fee2e2;color:#991b1b}
.profile{position:relative;cursor:pointer}.profile-dropdown{display:none;position:absolute;top:60px;right:0;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:200px;padding:8px;z-index:1000}
.profile-dropdown.show{display:block}.profile-dropdown a{display:flex;gap:10px;padding:12px;border-radius:8px;text-decoration:none;color:#333;font-size:14px}
.avatar{background-size:cover!important;background-position:center!important}
</style></head>
<body>
<?php include "sidebar.php"; ?>
<main class="main-content">
<header class="topbar">
  <div class="topbar-left"><button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button><div><p class="eyebrow">HALO, SELAMAT DATANG</p><h1>Pengaturan</h1></div></div>
  <div class="topbar-right">
    <div class="profile" id="profileBtn">
      <div class="avatar" id="headerAvatar" <?php if($foto_db) echo 'style="background-image:url(\''.htmlspecialchars($foto_db).'\')"'; ?>><?php if(!$foto_db) echo $inisial; ?></div>
      <div class="profile-info"><strong id="headerName"><?= htmlspecialchars($nama_db); ?></strong><span>Admin Sistem</span></div><i class="fa-solid fa-chevron-down"></i>
      <div class="profile-dropdown" id="profileDropdown"><a href="pengaturan.php">Pengaturan</a><a href="logout.php">Logout</a></div>
    </div>
  </div>
</header>
<section class="welcome"><div><h2>Pengaturan Akun</h2><p>Ubah informasi akun administrator Anda.</p></div><div class="date-chip"><span id="currentDate"></span></div></section>

<?php if($pesan): ?><div class="alert alert-ok" style="margin-top:18px">✅ <?= htmlspecialchars($pesan); ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-err" style="margin-top:18px">❌ <?= htmlspecialchars($error); ?></div><?php endif; ?>

<form action="proses_pengaturan.php" method="post" enctype="multipart/form-data" class="settings-area">
<section class="setting-card"><div class="setting-icon"><i class="fa-solid fa-user-pen"></i></div><div class="setting-content"><h2>Ganti Nama</h2><p>Nama ini buat tampilan di pojok kanan atas.</p><input type="text" name="nama" value="<?= htmlspecialchars($nama_db); ?>" required></div></section>
<section class="setting-card"><div class="setting-icon"><i class="fa-solid fa-lock"></i></div><div class="setting-content"><h2>Ganti Password</h2><p>Kosongkan kalau tidak mau ganti.</p>
<div class="pass-row"><input type="password" name="old_password" placeholder="Password lama"><button type="button" class="eye-btn" data-target="oldPassword"><i class="fa-regular fa-eye"></i></button></div>
<div class="pass-row"><input type="password" name="new_password" id="newPassword" placeholder="Password baru (min. 4 karakter)"><button type="button" class="eye-btn" data-target="newPassword"><i class="fa-regular fa-eye"></i></button></div>
<div class="pass-row"><input type="password" name="confirm_password" placeholder="Ulangi password baru"><button type="button" class="eye-btn" data-target="confirmPassword"><i class="fa-regular fa-eye"></i></button></div>
</div></section>
<section class="setting-card"><div class="setting-icon"><i class="fa-solid fa-camera"></i></div><div class="setting-content"><h2>Ganti Foto Profil</h2><p>Pilih foto baru. Kosongkan kalau tidak mau ganti.</p><div class="photo-row">
<?php if($foto_db): ?><img class="photo-preview" id="photoPreview" src="<?= htmlspecialchars($foto_db); ?>" style="display:block" alt="Foto profil"><?php else: ?><div class="photo-placeholder" id="photoPlaceholder"><?= $inisial; ?></div><img class="photo-preview" id="photoPreview" style="display:none" alt="Foto profil"><?php endif; ?>
<label class="file-label"><i class="fa-solid fa-upload"></i> Pilih Foto<input type="file" name="foto" id="profilePhoto" accept="image/*"></label>
<label style="font-size:13px"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto</label>
<span id="fileName" style="font-size:12px;color:#64748b">Belum ada foto dipilih</span></div></div></section>
<div class="save-row"><button type="submit" class="save-btn"><i class="fa-solid fa-floppy-disk"></i> Simpan</button></div>
</form>
<footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
</main>
<script>
document.getElementById('menuToggle').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('show'));
document.getElementById('currentDate').textContent = new window.Intl.DateTimeFormat('id-ID', {day: 'numeric',month: 'long',year: 'numeric'}).format(new window.Date());
const profileBtn=document.getElementById('profileBtn'), dropdown=document.getElementById('profileDropdown');
profileBtn.addEventListener('click',(e)=>{e.stopPropagation();dropdown.classList.toggle('show')});
document.addEventListener('click',()=>dropdown.classList.remove('show'));
document.querySelectorAll('.eye-btn').forEach(btn=>{btn.addEventListener('click',()=>{
  let inp = btn.previousElementSibling; if(!inp || inp.tagName!=='INPUT') inp=document.getElementById(btn.dataset.target);
  if(!inp) return; const icon=btn.querySelector('i');
  if(inp.type==='password'){inp.type='text';icon.className='fa-regular fa-eye-slash'}else{inp.type='password';icon.className='fa-regular fa-eye'}
})});
document.getElementById('profilePhoto').addEventListener('change',function(){
  const f=this.files[0]; if(!f) return;
  document.getElementById('fileName').textContent=f.name;
  const url=URL.createObjectURL(f);
  const prev=document.getElementById('photoPreview'); prev.src=url; prev.style.display='block';
  const ph=document.getElementById('photoPlaceholder'); if(ph) ph.style.display='none';
  const hv=document.getElementById('headerAvatar'); hv.textContent=''; hv.style.backgroundImage=`url("${url}")`;
});
</script></body></html>