<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.html");
  exit;
}

$active = 'arsip';
include 'koneksi.php';

if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM arsip WHERE id=$id");
  header("Location: arsip.php");
  exit;
}

if (isset($_GET['kembali'])) {
  $id = (int)$_GET['kembali'];
  $q = mysqli_query($koneksi, "SELECT * FROM arsip WHERE id=$id");
  $s = ($q) ? mysqli_fetch_assoc($q) : null;
  if ($s) {
    $nomor = mysqli_real_escape_string($koneksi, $s['nomor_surat'] ?? '');
    $perihal = mysqli_real_escape_string($koneksi, $s['perihal'] ?? '');
    $asal = mysqli_real_escape_string($koneksi, $s['asal'] ?? '');
    $ket = mysqli_real_escape_string($koneksi, $s['keterangan'] ?? '');
    $tgl = mysqli_real_escape_string($koneksi, $s['tanggal_arsip'] ?? '');
    if (strtolower($s['jenis'] ?? '') === 'keluar') {
      mysqli_query($koneksi, "INSERT INTO surat_keluar (nomor_surat, tanggal_surat, tujuan, perihal, keterangan) VALUES ('$nomor','$tgl','$asal','$perihal','$ket')");
    } else {
      mysqli_query($koneksi, "INSERT INTO surat_masuk (nomor_surat, tanggal_surat, asal_surat, perihal, keterangan) VALUES ('$nomor','$tgl','$asal','$perihal','$ket')");
    }
    mysqli_query($koneksi, "DELETE FROM arsip WHERE id=$id");
  }
  header("Location: arsip.php");
  exit;
}

$nama_profil = $_SESSION['nama'] ?? 'Administrator';
$foto_profil = $_SESSION['foto'] ?? '';
$uid = (int)($_SESSION['id'] ?? $_SESSION['user_id'] ?? 0);

if ($uid > 0 && isset($koneksi)) {
  $qu = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$uid LIMIT 1");
  if (!$qu || mysqli_num_rows($qu) == 0) {
    $qu = mysqli_query($koneksi, "SELECT * FROM admin WHERE id=$uid LIMIT 1");
  }
  if ($qu && $ru = mysqli_fetch_assoc($qu)) {
    if (!empty($ru['nama'])) {
      $nama_profil = $ru['nama'];
    } elseif (!empty($ru['nama_lengkap'])) {
      $nama_profil = $ru['nama_lengkap'];
    }
    $foto_profil = $ru['foto'] ?? '';
    $_SESSION['nama'] = $nama_profil;
    $_SESSION['foto'] = $foto_profil;
  }
}

$inisial_profil = strtoupper(substr(trim($nama_profil), 0, 2));
if ($inisial_profil === '') {
  $inisial_profil = 'AD';
}

$nama_aman = htmlspecialchars($nama_profil, ENT_QUOTES, 'UTF-8');
$inisial_aman = htmlspecialchars($inisial_profil, ENT_QUOTES, 'UTF-8');
$foto_aman = htmlspecialchars($foto_profil, ENT_QUOTES, 'UTF-8');
$style_avatar = ($foto_profil !== '') ? "background-image:url('" . $foto_aman . "');" : "";
$isi_avatar = ($foto_profil === '') ? $inisial_aman : "";

$data = mysqli_query($koneksi, "SELECT * FROM arsip ORDER BY id DESC");
$jumlah = ($data) ? mysqli_num_rows($data) : 0;
$rows = [];
if ($data) {
  while ($r = mysqli_fetch_assoc($data)) {
    $rows[] = $r;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arsip Surat | ARSIPKU</title>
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
    .view-archive{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:34px;padding:0 12px;border:0;border-radius:7px;background:#1E3A8A;color:#fff;font-size:10px;font-weight:600;cursor:pointer;white-space:nowrap}
    .archive-type{display:inline-block;padding:5px 9px;border-radius:20px;color:#3266c8;background:#edf3ff;font-size:9px;font-weight:600}
    .archive-type.keluar{color:#92400e;background:#fef3c7}
    tbody tr{cursor:pointer} tbody tr:hover{background:#f0f6ff}
    .aksi-wrap{display:flex;gap:7px;align-items:center}
    .btn-icon{width:34px;height:34px;border:1px solid #e9edf3;border-radius:7px;background:#fff;color:#64708a;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
    .btn-icon.kembali:hover{color:#059669;background:#ecfdf5}.btn-icon.del:hover{color:#ef4444;background:#fef2f2}
    .empty{text-align:center;padding:40px 10px;color:#94a3b8}.empty i{font-size:36px;margin-bottom:12px;display:block}
    .notification-wrapper{position:relative!important}.notification-panel{position:absolute!important;top:55px!important;right:0!important;width:280px!important;z-index:999!important}
    .profile{position:relative;cursor:pointer}.profile-dropdown{display:none;position:absolute;top:60px;right:0;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:200px;padding:8px;z-index:1000}
    .profile-dropdown.show{display:block}.profile-dropdown a{display:flex;align-items:center;gap:10px;padding:12px;border-radius:8px;text-decoration:none;color:#333;font-size:14px}
    .avatar{background-size:cover!important;background-position:center!important}
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;justify-content:center;align-items:center;padding:20px}.modal-overlay.show{display:flex}
    .modal-box{background:white;width:100%;max-width:500px;border-radius:16px;padding:24px;position:relative;max-height:90vh;overflow-y:auto}
    .modal-close{position:absolute;top:15px;right:18px;border:none;background:none;font-size:20px;cursor:pointer}
    .detail-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;font-size:14px}.detail-row b{color:#666}
    .btn-row{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}
    .btn-batal{padding:11px 18px;border:1px solid #ddd;background:#fff;border-radius:9px;cursor:pointer}
    .btn-simpan{padding:11px 18px;border:0;background:#1E3A8A;color:#fff;border-radius:9px;cursor:pointer;font-weight:600}
    .btn-hapus{padding:11px 18px;border:0;background:#ef4444;color:#fff;border-radius:9px;cursor:pointer;font-weight:600;text-decoration:none}
    .btn-kembali{padding:11px 18px;border:0;background:#059669;color:#fff;border-radius:9px;cursor:pointer;font-weight:600;text-decoration:none}
    @media(max-width:560px){.page-actions{align-items:stretch;flex-direction:column}.search-box{width:100%}}
  </style>
</head>
<body>
  <?php include "sidebar.php"; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
        <div><p class="eyebrow">PENYIMPANAN DOKUMEN</p><h1>Arsip Surat</h1></div>
      </div>
      <div class="topbar-right">
        <div class="notification-wrapper">
          <input type="checkbox" id="notificationToggle">
          <label for="notificationToggle" class="icon-button"><i class="fa-regular fa-bell"></i></label>
          <div class="notification-panel"><h3>Notifikasi</h3><div class="empty-notification"><p>Belum ada notifikasi baru</p></div></div>
        </div>
        <div class="profile" id="profileBtn">
          <div class="avatar" id="headerAvatar" style="<?php echo $style_avatar; ?>"><?php echo $isi_avatar; ?></div>
          <div class="profile-info"><strong id="namaDashboard"><?php echo $nama_aman; ?></strong><span>Admin Sistem</span></div>
          <i class="fa-solid fa-chevron-down"></i>
          <div class="profile-dropdown" id="profileDropdown"><a href="pengaturan.php">Pengaturan</a><a href="logout.php">Logout</a></div>
        </div>
      </div>
    </header>

    <section class="welcome">
      <div><h2>Arsip Surat</h2><p>Lihat dan telusuri dokumen surat yang telah disimpan.</p></div>
      <div class="date-chip"><i class="fa-regular fa-calendar"></i><span id="currentDate">1 Desember 2026</span></div>
    </section>

    <section class="table-card" id="cardArsip" data-jumlah="<?php echo (int)$jumlah; ?>">
      <div class="table-heading">
        <div><h2>Daftar Arsip Surat</h2><p>Kumpulan surat masuk dan surat keluar yang tersimpan dalam arsip.</p></div>
        <span class="stat-note">Total: <strong><?php echo (int)$jumlah; ?></strong> arsip</span>
      </div>
      <div class="page-actions">
        <label class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="searchInput" placeholder="Cari nomor surat, perihal, atau jenis..."></label>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>NO</th><th>NOMOR SURAT</th><th>TANGGAL</th><th>PERIHAL</th><th>JENIS SURAT</th><th>AKSI</th></tr></thead>
          <tbody id="tbodyArsip">
            <?php $no = 1; foreach ($rows as $s): ?>
            <?php
              $idArsip = (int)($s['id'] ?? 0);
              $noSurat = htmlspecialchars($s['nomor_surat'] ?? '', ENT_QUOTES, 'UTF-8');
              $tglArsip = htmlspecialchars($s['tanggal_arsip'] ?? '', ENT_QUOTES, 'UTF-8');
              $perihalSurat = htmlspecialchars($s['perihal'] ?? '', ENT_QUOTES, 'UTF-8');
              $jenisRaw = $s['jenis'] ?? 'Masuk';
              $isKeluar = (strtolower($jenisRaw) === 'keluar');
              $kelasJenis = $isKeluar ? 'archive-type keluar' : 'archive-type';
              $labelJenis = $isKeluar ? 'Surat Keluar' : 'Surat Masuk';
              $asalSurat = htmlspecialchars($s['asal'] ?? '-', ENT_QUOTES, 'UTF-8');
              $ketSurat = htmlspecialchars($s['keterangan'] ?? '-', ENT_QUOTES, 'UTF-8');
            ?>
            <tr>
              <td><?php echo str_pad($no++, 2, '0', STR_PAD_LEFT); ?></td>
              <td class="letter-number"><?php echo $noSurat; ?></td>
              <td><?php echo $tglArsip; ?></td>
              <td><?php echo $perihalSurat; ?></td>
              <td><span class="<?php echo $kelasJenis; ?>"><?php echo $labelJenis; ?></span></td>
              <td>
                <div class="aksi-wrap">
                  <button type="button" class="view-archive btn-lihat-arsip" data-nomor="<?php echo $noSurat; ?>" data-tanggal="<?php echo $tglArsip; ?>" data-perihal="<?php echo $perihalSurat; ?>" data-jenis="<?php echo htmlspecialchars($labelJenis, ENT_QUOTES, 'UTF-8'); ?>" data-asal="<?php echo $asalSurat; ?>" data-ket="<?php echo $ketSurat; ?>"><i class="fa-regular fa-eye"></i> Lihat Arsip</button>
                  <a class="btn-icon kembali btn-kembali-arsip" href="javascript:void(0)" data-id="<?php echo $idArsip; ?>" data-nomor="<?php echo $noSurat; ?>" data-jenis="<?php echo htmlspecialchars($labelJenis, ENT_QUOTES, 'UTF-8'); ?>"><i class="fa-solid fa-rotate-left"></i></a>
                  <a class="btn-icon del btn-hapus-arsip" href="javascript:void(0)" data-id="<?php echo $idArsip; ?>" data-nomor="<?php echo $noSurat; ?>"><i class="fa-regular fa-trash-can"></i></a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if ($jumlah == 0): ?>
            <tr><td colspan="6" style="text-align:center;padding:20px;">Belum ada arsip.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <div class="empty" id="emptyArsip" style="display:none;"><i class="fa-solid fa-box-open"></i><p>Belum ada arsip.</p></div>
      </div>
      <div class="table-footer"><span id="tableInfo">Menampilkan <?php echo (int)$jumlah; ?> arsip surat</span></div>
    </section>
    <footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
  </main>

  <div class="modal-overlay" id="modalLihat">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="tutupModal('modalLihat')">&times;</button>
      <p style="color:#1E3A8A;font-weight:bold;font-size:12px;">DETAIL ARSIP SURAT</p>
      <h3 id="vPerihal">-</h3>
      <div class="detail-row"><b>Nomor Surat</b><span id="vNomor">-</span></div>
      <div class="detail-row"><b>Tanggal</b><span id="vTanggal">-</span></div>
      <div class="detail-row"><b>Jenis Surat</b><span id="vJenis">-</span></div>
      <div class="detail-row"><b>Asal / Tujuan</b><span id="vAsal">-</span></div>
      <div class="detail-row"><b>Status</b><span style="color:#16a34a;font-weight:600;">Tersimpan di Arsip</span></div>
      <p><b>Keterangan:</b><br><span id="vKet">-</span></p>
      <div class="btn-row">
        <button type="button" class="btn-batal" onclick="tutupModal('modalLihat')">Tutup</button>
        <button type="button" class="btn-simpan" onclick="tutupModal('modalLihat')">Oke</button>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="modalHapus">
    <div class="modal-box" style="text-align:center;">
      <h3>Yakin mau hapus?</h3>
      <p>Arsip <b id="hapusNomor">-</b> akan dihapus permanen.</p>
      <div class="btn-row" style="justify-content:center;">
        <button type="button" class="btn-batal" onclick="tutupModal('modalHapus')">Batal</button>
        <a class="btn-hapus" id="btnHapusFix" href="#">Ya, Hapus</a>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="modalKembali">
    <div class="modal-box" style="text-align:center;">
      <h3>Kembalikan Surat?</h3>
      <p>Arsip <b id="kembaliNomor">-</b> akan dikembalikan ke menu <b id="kembaliKe">-</b>.</p>
      <div class="btn-row" style="justify-content:center;">
        <button type="button" class="btn-batal" onclick="tutupModal('modalKembali')">Batal</button>
        <a class="btn-kembali" id="btnKembaliFix" href="#">Ya, Kembalikan</a>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('menuToggle').addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('show');
    });

    document.getElementById('currentDate').textContent = new window.Intl.DateTimeFormat('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    }).format(new window.Date());

    const profileBtn = document.getElementById('profileBtn');
    const dropdown = document.getElementById('profileDropdown');
    profileBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      dropdown.classList.toggle('show');
    });
    document.addEventListener('click', function () {
      dropdown.classList.remove('show');
    });

    function tutupModal(id) {
      document.getElementById(id).classList.remove('show');
    }
    document.querySelectorAll('.modal-overlay').forEach(function (m) {
      m.addEventListener('click', function (e) {
        if (e.target === m) m.classList.remove('show');
      });
    });

    document.querySelectorAll('.btn-lihat-arsip').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('vNomor').textContent = this.dataset.nomor || '-';
        document.getElementById('vTanggal').textContent = this.dataset.tanggal || '-';
        document.getElementById('vPerihal').textContent = this.dataset.perihal || '-';
        document.getElementById('vJenis').textContent = this.dataset.jenis || '-';
        document.getElementById('vAsal').textContent = this.dataset.asal || '-';
        document.getElementById('vKet').textContent = this.dataset.ket || '-';
        document.getElementById('modalLihat').classList.add('show');
      });
    });

    document.querySelectorAll('.btn-kembali-arsip').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('kembaliNomor').textContent = this.dataset.nomor || '-';
        document.getElementById('kembaliKe').textContent = this.dataset.jenis || 'Surat Masuk';
        document.getElementById('btnKembaliFix').href = 'arsip.php?kembali=' + (this.dataset.id || 0);
        document.getElementById('modalKembali').classList.add('show');
      });
    });

    document.querySelectorAll('.btn-hapus-arsip').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('hapusNomor').textContent = this.dataset.nomor || '-';
        document.getElementById('btnHapusFix').href = 'arsip.php?hapus=' + (this.dataset.id || 0);
        document.getElementById('modalHapus').classList.add('show');
      });
    });

    const totalArsip = document.getElementById('cardArsip').dataset.jumlah || '0';
    document.getElementById('searchInput').addEventListener('input', function () {
      const k = this.value.toLowerCase();
      let t = 0;
      document.querySelectorAll('#tbodyArsip tr').forEach(function (r) {
        const c = r.textContent.toLowerCase().includes(k);
        r.hidden = !c;
        if (c) t++;
      });
      document.getElementById('tableInfo').textContent = 'Menampilkan ' + t + ' dari ' + totalArsip + ' arsip surat';
      document.getElementById('emptyArsip').style.display = t === 0 ? 'block' : 'none';
    });
  </script>
</body>
</html>