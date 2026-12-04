<?php
session_start();
if(!isset($_SESSION['login'])){ header("Location: login.html"); exit; }
$active = 'surat-keluar';
include 'koneksi.php';

// SIMPAN / EDIT
if(isset($_POST['simpan'])){
  $id = (int)($_POST['id'] ?? 0);
  $nomor = mysqli_real_escape_string($koneksi, $_POST['nomor']);
  $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
  $tujuan = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
  $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
  $ket = mysqli_real_escape_string($koneksi, $_POST['ket']);
  if($id>0){
    mysqli_query($koneksi, "UPDATE surat_keluar SET nomor_surat='$nomor', tanggal_surat='$tanggal', tujuan='$tujuan', perihal='$perihal', keterangan='$ket' WHERE id=$id");
  } else {
    mysqli_query($koneksi, "INSERT INTO surat_keluar (nomor_surat, tanggal_surat, tujuan, perihal, keterangan) VALUES ('$nomor','$tanggal','$tujuan','$perihal','$ket')");
  }
  header("Location: surat-keluar.php"); exit;
}
// HAPUS
if(isset($_GET['hapus'])){
  $id=(int)$_GET['hapus']; mysqli_query($koneksi,"DELETE FROM surat_keluar WHERE id=$id");
  header("Location: surat-keluar.php"); exit;
}
// ARSIPKAN
if(isset($_GET['arsip'])){
  $id=(int)$_GET['arsip']; $q=mysqli_query($koneksi,"SELECT * FROM surat_keluar WHERE id=$id"); $s=mysqli_fetch_assoc($q);
  if($s){
    $nomor=mysqli_real_escape_string($koneksi,$s['nomor_surat']); $perihal=mysqli_real_escape_string($koneksi,$s['perihal']);
    $asal=mysqli_real_escape_string($koneksi,$s['tujuan']); $ket=mysqli_real_escape_string($koneksi,$s['keterangan']);
    $tgl=date('Y-m-d');
    mysqli_query($koneksi,"INSERT INTO arsip (nomor_surat, perihal, asal, jenis, tanggal_arsip, status, keterangan) VALUES ('$nomor','$perihal','$asal','Keluar','$tgl','Diarsipkan','$ket')");
    mysqli_query($koneksi,"DELETE FROM surat_keluar WHERE id=$id");
  }
  header("Location: surat-keluar.php"); exit;
}

// PROFIL USER DARI DB
$nama_profil = $_SESSION['nama'] ?? 'Administrator';
$foto_profil = $_SESSION['foto'] ?? '';
$uid = (int)($_SESSION['id'] ?? $_SESSION['user_id'] ?? 0);
if($uid > 0 && isset($koneksi)){
  $qu = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$uid LIMIT 1");
  if(!$qu || mysqli_num_rows($qu) == 0){
    $qu = mysqli_query($koneksi, "SELECT * FROM admin WHERE id=$uid LIMIT 1");
  }
  if($qu && $ru = mysqli_fetch_assoc($qu)){
    if(!empty($ru['nama'])){ $nama_profil = $ru['nama']; }
    elseif(!empty($ru['nama_lengkap'])){ $nama_profil = $ru['nama_lengkap']; }
    $foto_profil = $ru['foto'] ?? '';
    $_SESSION['nama'] = $nama_profil;
    $_SESSION['foto'] = $foto_profil;
  }
}
$inisial_profil = strtoupper(substr(trim($nama_profil), 0, 2));
if($inisial_profil === '') $inisial_profil = 'AD';

$data = mysqli_query($koneksi, "SELECT * FROM surat_keluar ORDER BY id DESC");
$rows=[]; while($r=mysqli_fetch_assoc($data)) $rows[]=$r;
$jumlah=count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surat Keluar | ARSIPKU</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    *{box-sizing:border-box} body{margin:0;overflow-x:hidden}
    .sidebar{width:260px!important;flex-shrink:0}
    .main-content{margin-left:260px!important;width:calc(100% - 260px)!important;max-width:calc(100% - 260px)!important;padding:22px 24px!important}
    .topbar{display:flex!important;justify-content:space-between!important;align-items:center!important;width:100%!important}
    .topbar-right{display:flex!important;align-items:center!important;gap:14px!important;margin-left:auto!important}
    .welcome,.table-card{width:100%!important;max-width:100%!important}
    .welcome{display:flex!important;justify-content:space-between!important;align-items:center!important}
    .table-wrap{overflow-x:auto}
    @media(max-width:900px){.sidebar{width:260px!important}.main-content{margin-left:0!important;width:100%!important;max-width:100%!important}}
    .page-actions{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:22px 0 18px}
    .search-box{display:flex;align-items:center;gap:10px;width:min(340px,100%);padding:0 13px;height:42px;border:1px solid #e7ebf2;border-radius:9px;background:#fff;color:#929bad}
    .search-box input{width:100%;border:0;outline:0;background:transparent;color:#172033;font:inherit;font-size:11px}
    .add-button{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:42px;padding:0 16px;border:0;border-radius:9px;background:#1E3A8A;color:#fff;font:inherit;font-size:11px;font-weight:600;cursor:pointer;white-space:nowrap}
    .action-buttons{display:flex;gap:7px}
    .action-buttons button,.action-buttons a{width:29px;height:29px;border:1px solid #e9edf3;border-radius:7px;background:#fff;color:#64708a;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
    .action-buttons a.del:hover{color:#ef4444;background:#fef2f2}
    .action-buttons a.arsip:hover{color:#059669;background:#ecfdf5}
    tbody tr{cursor:pointer} tbody tr:hover{background:#f0f6ff}
    .notification-wrapper{position:relative!important}.notification-panel{position:absolute!important;top:55px!important;right:0!important;width:280px!important;z-index:999!important}
    .profile{position:relative;cursor:pointer}.profile-dropdown{display:none;position:absolute;top:60px;right:0;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:200px;padding:8px;z-index:1000}
    .profile .fa-chevron-down{font-size:14px!important;color:#111827!important}
    .profile-dropdown.show{display:block}.profile-dropdown a{display:flex;align-items:center;gap:10px;padding:12px;border-radius:8px;text-decoration:none;color:#333;font-size:14px}
    .profile-dropdown a:hover{background:#fef2f2;color:#ef4444}
    .avatar{background-size:cover!important;background-position:center!important}
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;justify-content:center;align-items:center;padding:20px}
    .modal-overlay.show{display:flex}.modal-box{background:white;width:100%;max-width:500px;border-radius:16px;padding:24px;position:relative;max-height:90vh;overflow-y:auto}
    .modal-close{position:absolute;top:15px;right:18px;border:none;background:none;font-size:20px;cursor:pointer}
    .detail-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;font-size:14px}.detail-row b{color:#666}
    .form-group{margin-bottom:14px}.form-group label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
    .form-group input,.form-group textarea{width:100%;padding:11px 12px;border:1px solid #e7ebf2;border-radius:9px;font:inherit;font-size:14px;outline:none;box-sizing:border-box}
    .btn-row{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}
    .btn-batal{padding:11px 18px;border:1px solid #ddd;background:#fff;border-radius:9px;cursor:pointer;text-decoration:none;color:#333}
    .btn-simpan{padding:11px 18px;border:0;background:#1E3A8A;color:#fff;border-radius:9px;cursor:pointer;font-weight:600}
    .btn-hapus{padding:11px 18px;border:0;background:#ef4444;color:#fff;border-radius:9px;cursor:pointer;font-weight:600;text-decoration:none}
    .btn-arsip{padding:11px 18px;border:0;background:#059669;color:#fff;border-radius:9px;cursor:pointer;font-weight:600;text-decoration:none}
    @media(max-width:560px){.page-actions{align-items:stretch;flex-direction:column-reverse}.search-box,.add-button{width:100%}}
  </style>
</head>
<body>
  <?php include "sidebar.php"; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left"><button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button><div><p class="eyebrow">MANAJEMEN DOKUMEN</p><h1>Surat Keluar</h1></div></div>
      <div class="topbar-right">
        <div class="notification-wrapper"><input type="checkbox" id="notificationToggle"><label for="notificationToggle" class="icon-button"><i class="fa-regular fa-bell"></i></label><div class="notification-panel"><h3>Notifikasi</h3><div class="empty-notification"><i class="fa-regular fa-bell"></i><p>Belum ada notifikasi baru</p></div></div></div>
        <div class="profile" id="profileBtn">
          <div class="avatar" id="avatarNama"<?php if(!empty($foto_profil)) echo ' style="background-image:url(\''.htmlspecialchars($foto_profil, ENT_QUOTES).'\')"'; ?>><?php if(empty($foto_profil)) echo htmlspecialchars($inisial_profil, ENT_QUOTES); ?></div>
          <div class="profile-info"><strong id="namaDashboard"><?= htmlspecialchars($nama_profil, ENT_QUOTES); ?></strong><span>Admin Sistem</span></div>
          <i class="fa-solid fa-chevron-down profile-chevron"></i>
          <div class="profile-dropdown" id="profileDropdown"><a href="pengaturan.php"><i class="fa-solid fa-gear"></i> Pengaturan</a><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></div>
        </div>
      </div>
    </header>
    <section class="welcome"><div><h2>Data Surat Keluar</h2><p>Kelola dan pantau seluruh surat yang dikirim.</p></div><div class="date-chip"><i class="fa-regular fa-calendar"></i><span id="currentDate">1 Desember 2026</span></div></section>
    <section class="table-card">
      <div class="table-heading"><div><h2>Daftar Surat Keluar</h2><p>Berikut adalah daftar surat keluar yang tercatat dalam sistem.</p></div><span class="stat-note">Total: <strong><?= $jumlah; ?></strong> surat</span></div>
      <div class="page-actions"><label class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="searchInput" placeholder="Cari nomor surat, tujuan, atau perihal..."></label><button class="add-button" onclick="bukaTambah()"><i class="fa-solid fa-plus"></i> Tambah Surat Keluar</button></div>
      <div class="table-wrap"><table><thead><tr><th>NO</th><th>NOMOR SURAT</th><th>TANGGAL</th><th>TUJUAN</th><th>PERIHAL</th><th>AKSI</th></tr></thead>
        <tbody id="tbodyKeluar">
        <?php $no=1; foreach($rows as $s){ ?>
          <tr>
            <td><?= str_pad($no++,2,'0',STR_PAD_LEFT); ?></td>
            <td class="letter-number"><?= htmlspecialchars($s['nomor_surat']); ?></td>
            <td><?= htmlspecialchars($s['tanggal_surat']); ?></td>
            <td><?= htmlspecialchars($s['tujuan']); ?></td>
            <td><?= htmlspecialchars($s['perihal']); ?></td>
            <td><div class="action-buttons">
              <button title="Lihat" onclick='bukaLihat(<?= json_encode($s); ?>)'><i class="fa-regular fa-eye"></i></button>
              <button title="Edit" onclick='bukaEdit(<?= json_encode($s); ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
              <a title="Arsipkan" class="arsip" href="javascript:void(0)" onclick="bukaArsip(<?= $s['id']; ?>,'<?= htmlspecialchars($s['nomor_surat'],ENT_QUOTES); ?>')"><i class="fa-solid fa-box-archive"></i></a>
              <a title="Hapus" class="del" href="javascript:void(0)" onclick="bukaHapus(<?= $s['id']; ?>,'<?= htmlspecialchars($s['nomor_surat'],ENT_QUOTES); ?>')"><i class="fa-regular fa-trash-can"></i></a>
            </div></td>
          </tr>
        <?php } ?>
        <?php if($jumlah==0) echo '<tr><td colspan="6" style="text-align:center;padding:20px;">Belum ada surat keluar.</td></tr>'; ?>
        </tbody></table></div>
      <div class="table-footer"><span id="tableInfo">Menampilkan <?= $jumlah; ?> surat keluar</span></div>
    </section>
    <footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
  </main>
  <div class="modal-overlay" id="modalLihat"><div class="modal-box"><button class="modal-close" onclick="tutupModal('modalLihat')">&times;</button><p style="color:#1E3A8A;font-weight:bold;font-size:12px;">DETAIL SURAT KELUAR</p><h3 id="vPerihal">-</h3><div class="detail-row"><b>Nomor Surat</b><span id="vNomor">-</span></div><div class="detail-row"><b>Tanggal</b><span id="vTanggal">-</span></div><div class="detail-row"><b>Tujuan</b><span id="vTujuan">-</span></div><p style="margin-top:15px;font-size:14px;line-height:1.6;color:#444;"><b>Keterangan:</b><br><span id="vKet">-</span></p></div></div>
  <div class="modal-overlay" id="modalForm"><div class="modal-box"><button class="modal-close" onclick="tutupModal('modalForm')">&times;</button><h3 id="judulForm">Tambah Surat Keluar</h3><form method="POST"><input type="hidden" name="id" id="fId" value="0"><div class="form-group"><label>Nomor Surat</label><input name="nomor" id="fNomor" placeholder="Masukkan nomor surat, contoh: 001/SK/I/2026" required></div><div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" id="fTanggal" required></div><div class="form-group"><label>Tujuan</label><input name="tujuan" id="fTujuan" placeholder="Masukkan nama tujuan, contoh: Dinas Pendidikan" required></div><div class="form-group"><label>Perihal</label><input name="perihal" id="fPerihal" placeholder="Masukkan perihal surat, contoh: Pemberitahuan Kegiatan" required></div><div class="form-group"><label>Keterangan</label><textarea name="ket" id="fKet" rows="3" placeholder="Masukkan keterangan surat..."></textarea></div><div class="btn-row"><button type="button" class="btn-batal" onclick="tutupModal('modalForm')">Batal</button><button type="submit" name="simpan" class="btn-simpan">Simpan</button></div></form></div></div>
  <div class="modal-overlay" id="modalHapus"><div class="modal-box" style="text-align:center;"><h3>Yakin mau hapus?</h3><p>Surat <b id="hapusNomor">-</b> akan dihapus permanen.</p><div class="btn-row" style="justify-content:center;"><button class="btn-batal" onclick="tutupModal('modalHapus')">Batal</button><a class="btn-hapus" id="btnHapusFix" href="#">Ya, Hapus</a></div></div></div>
  <div class="modal-overlay" id="modalArsip"><div class="modal-box" style="text-align:center;"><h3>Arsipkan Surat?</h3><p>Surat <b id="arsipNomor">-</b> akan dipindah ke menu Arsip.</p><div class="btn-row" style="justify-content:center;"><button class="btn-batal" onclick="tutupModal('modalArsip')">Batal</button><a class="btn-arsip" id="btnArsipFix" href="#">Ya, Arsipkan</a></div></div></div>
  <script>
    document.getElementById('menuToggle').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('show'));
    document.getElementById('currentDate').textContent = new window.Intl.DateTimeFormat('id-ID', {day: 'numeric',month: 'long',year: 'numeric'
}).format(new window.Date());
    const profileBtn=document.getElementById('profileBtn'),dropdown=document.getElementById('profileDropdown');
    profileBtn.addEventListener('click',e=>{e.stopPropagation();dropdown.classList.toggle('show')});
    document.addEventListener('click',()=>dropdown.classList.remove('show'));
    function tutupModal(id){document.getElementById(id).classList.remove('show')}
    document.querySelectorAll('.modal-overlay').forEach(m=>{m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('show')})});
    function bukaLihat(s){document.getElementById('vNomor').textContent=s.nomor_surat;document.getElementById('vTanggal').textContent=s.tanggal_surat;document.getElementById('vTujuan').textContent=s.tujuan;document.getElementById('vPerihal').textContent=s.perihal;document.getElementById('vKet').textContent=s.keterangan||'-';document.getElementById('modalLihat').classList.add('show')}
    function bukaTambah(){document.getElementById('judulForm').textContent='Tambah Surat Keluar';document.getElementById('fId').value=0;['fNomor','fTanggal','fTujuan','fPerihal','fKet'].forEach(id=>document.getElementById(id).value='');document.getElementById('modalForm').classList.add('show')}
    function bukaEdit(s){document.getElementById('judulForm').textContent='Edit Surat Keluar';document.getElementById('fId').value=s.id;document.getElementById('fNomor').value=s.nomor_surat;document.getElementById('fTanggal').value=s.tanggal_surat;document.getElementById('fTujuan').value=s.tujuan;document.getElementById('fPerihal').value=s.perihal;document.getElementById('fKet').value=s.keterangan||'';document.getElementById('modalForm').classList.add('show')}
    function bukaHapus(id,nomor){document.getElementById('hapusNomor').textContent=nomor;document.getElementById('btnHapusFix').href='surat-keluar.php?hapus='+id;document.getElementById('modalHapus').classList.add('show')}
    function bukaArsip(id,nomor){document.getElementById('arsipNomor').textContent=nomor;document.getElementById('btnArsipFix').href='surat-keluar.php?arsip='+id;document.getElementById('modalArsip').classList.add('show')}
    document.getElementById('searchInput').addEventListener('input',function(){const k=this.value.toLowerCase();let t=0;document.querySelectorAll('#tbodyKeluar tr').forEach(r=>{const c=r.textContent.toLowerCase().includes(k);r.hidden=!c;if(c)t++});document.getElementById('tableInfo').textContent=`Menampilkan ${t} dari <?= $jumlah; ?> surat keluar`});
  </script>
</body>
</html>