<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.html"); exit; }
$active = 'disposisi';
include 'koneksi.php';

// --- AUTO-DETEKSI NAMA KOLOM ASLI DI DATABASE KAMU ---
$colsQ = mysqli_query($koneksi, "SHOW COLUMNS FROM disposisi");
$cols = [];
if ($colsQ) { while ($c = mysqli_fetch_assoc($colsQ)) { $cols[] = strtolower($c['Field']); } }

function cariKolom($cols, $kata, &$sudahDipakai) {
  foreach ($kata as $k) {
    foreach ($cols as $col) {
      if (!in_array($col, $sudahDipakai, true) && strpos($col, $k) !== false) {
        $sudahDipakai[] = $col;
        return $col;
      }
    }
  }
  return null;
}

$sudahDipakai = [];
$colId = cariKolom($cols, ['id'], $sudahDipakai) ?? 'id';
$colNomor = cariKolom($cols, ['no_surat','nomor','surat'], $sudahDipakai);
$colTujuan = cariKolom($cols, ['tujuan','kepada','diteruskan','teruskan','untuk'], $sudahDipakai);
$colTanggal = cariKolom($cols, ['tanggal','tgl','date'], $sudahDipakai);
$colKet = cariKolom($cols, ['keterangan','ket','isi','catatan','pesan','tindak'], $sudahDipakai);

if (isset($_POST['simpan'])) {
  $id = (int)($_POST['id'] ?? 0);
  $nomor = mysqli_real_escape_string($koneksi, $_POST['nomor'] ?? '');
  $tujuan = mysqli_real_escape_string($koneksi, $_POST['tujuan'] ?? '');
  $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
  $ket = mysqli_real_escape_string($koneksi, $_POST['ket'] ?? '');
  if ($id > 0) {
    $sets = [];
    $usedSetCols = [];
    foreach ([
      [$colNomor, $nomor],
      [$colTujuan, $tujuan],
      [$colTanggal, $tanggal],
      [$colKet, $ket],
    ] as [$colName, $colVal]) {
      if ($colName && !in_array($colName, $usedSetCols, true)) {
        $usedSetCols[] = $colName;
        $sets[] = "`$colName`='$colVal'";
      }
    }
    if ($sets) mysqli_query($koneksi, "UPDATE disposisi SET ".implode(',', $sets)." WHERE `$colId`=$id");
  } else {
    $f = []; $v = [];
    $usedInsertCols = [];
    foreach ([
      [$colNomor, $nomor],
      [$colTujuan, $tujuan],
      [$colTanggal, $tanggal],
      [$colKet, $ket],
    ] as [$colName, $colVal]) {
      if ($colName && !in_array($colName, $usedInsertCols, true)) {
        $usedInsertCols[] = $colName;
        $f[] = "`$colName`";
        $v[] = "'$colVal'";
      }
    }
    if ($f) mysqli_query($koneksi, "INSERT INTO disposisi (".implode(',', $f).") VALUES (".implode(',', $v).")");
  }
  header("Location: disposisi.php"); exit;
}

if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM disposisi WHERE `$colId`=$id");
  header("Location: disposisi.php"); exit;
}

// PROFIL USER DARI DB
$nama_profil = $_SESSION['nama'] ?? 'Administrator';
$foto_profil = $_SESSION['foto'] ?? '';
$uid = (int)($_SESSION['id'] ?? $_SESSION['user_id'] ?? 0);

if ($uid > 0 && isset($koneksi)) {
  $qu = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$uid LIMIT 1");
  if (!$qu || mysqli_num_rows($qu) == 0) {
    $qu = mysqli_query($koneksi, "SELECT * FROM admin WHERE id=$uid LIMIT 1");
  }
  if ($qu && $ru = mysqli_fetch_assoc($qu)) {
    if (!empty($ru['nama'])) { $nama_profil = $ru['nama']; }
    elseif (!empty($ru['nama_lengkap'])) { $nama_profil = $ru['nama_lengkap']; }
    $foto_profil = $ru['foto'] ?? '';
    $_SESSION['nama'] = $nama_profil;
    $_SESSION['foto'] = $foto_profil;
  }
}

$inisial = 'AD';
$parts = explode(' ', trim($nama_profil));
if (count($parts) >= 2) {
  $inisial = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
} else {
  $inisial = strtoupper(substr(trim($nama_profil), 0, 2));
}
if ($inisial === '') $inisial = 'AD';

$nama_aman = htmlspecialchars($nama_profil, ENT_QUOTES, 'UTF-8');
$inisial_aman = htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8');
$foto_aman = htmlspecialchars($foto_profil, ENT_QUOTES, 'UTF-8');
$avatar_style = ($foto_profil !== '') ? "background-image:url('" . $foto_aman . "');" : "";
$avatar_teks = ($foto_profil === '') ? $inisial_aman : "";

$data = mysqli_query($koneksi, "SELECT * FROM disposisi ORDER BY `$colId` DESC");
$rows = [];
if ($data) { while ($r = mysqli_fetch_assoc($data)) { $rows[] = $r; } }
$jumlah = count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Disposisi | ARSIPKU</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    *{box-sizing:border-box} body{margin:0;overflow-x:hidden}
    .sidebar{width:260px!important}.main-content{margin-left:260px!important;width:calc(100% - 260px)!important;padding:22px 24px!important}
    .topbar{display:flex!important;justify-content:space-between!important;align-items:center!important}.topbar-right{display:flex!important;gap:14px!important;margin-left:auto!important}
    .welcome,.table-card{width:100%!important}.welcome{display:flex!important;justify-content:space-between!important;align-items:center!important}
    @media(max-width:900px){.main-content{margin-left:0!important;width:100%!important}}
    .page-actions{display:flex;justify-content:space-between;gap:14px;margin:22px 0 18px}
    .search-box{display:flex;align-items:center;gap:10px;width:min(340px,100%);padding:0 13px;height:42px;border:1px solid #e7ebf2;border-radius:9px;background:#fff}
    .search-box input{width:100%;border:0;outline:0;font:inherit;font-size:11px}
    .add-button{display:inline-flex;align-items:center;gap:9px;min-height:42px;padding:0 16px;border:0;border-radius:9px;background:#1E3A8A;color:#fff;font-size:11px;font-weight:600;cursor:pointer}
    .action-buttons{display:flex;gap:7px}.action-buttons button,.action-buttons a{width:29px;height:29px;border:1px solid #e9edf3;border-radius:7px;background:#fff;color:#64708a;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
    tbody tr:hover{background:#f0f6ff}.description-cell{min-width:190px;line-height:1.5}
    .profile{position:relative;cursor:pointer}.profile-dropdown{display:none;position:absolute;top:60px;right:0;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:200px;padding:8px;z-index:1000}
    .profile-dropdown.show{display:block}.profile-dropdown a{display:flex;gap:10px;padding:12px;border-radius:8px;text-decoration:none;color:#333;font-size:14px}
    .avatar{background-size:cover!important;background-position:center!important}
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;justify-content:center;align-items:center;padding:20px}.modal-overlay.show{display:flex}
    .modal-box{background:white;width:100%;max-width:500px;border-radius:16px;padding:24px;position:relative;max-height:90vh;overflow-y:auto}
    .modal-close{position:absolute;top:15px;right:18px;border:none;background:none;font-size:20px;cursor:pointer}
    .detail-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;font-size:14px}
    .form-group{margin-bottom:14px}.form-group label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
    .form-group input,.form-group textarea{width:100%;padding:11px 12px;border:1px solid #e7ebf2;border-radius:9px;font:inherit;font-size:14px;outline:none}
    .btn-row{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}
    .btn-batal{padding:11px 18px;border:1px solid #ddd;background:#fff;border-radius:9px;cursor:pointer;text-decoration:none;color:#333}
    .btn-simpan{padding:11px 18px;border:0;background:#1E3A8A;color:#fff;border-radius:9px;font-weight:600;cursor:pointer}
    .btn-hapus{padding:11px 18px;border:0;background:#ef4444;color:#fff;border-radius:9px;font-weight:600;text-decoration:none}
    .notification-wrapper{position:relative!important}.notification-panel{position:absolute!important;top:55px!important;right:0!important;width:280px!important;z-index:999!important}
    .table-heading .stat-note{font-size:11px!important;color:#94a3b8!important;font-weight:400!important}
    .table-heading .stat-note strong{font-size:11px!important;color:#94a3b8!important;font-weight:400!important}
  </style>
</head>
<body>
  <?php include "sidebar.php"; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
        <div><p class="eyebrow">MANAJEMEN DOKUMEN</p><h1>Disposisi</h1></div>
      </div>
      <div class="topbar-right">
        <div class="notification-wrapper">
          <input type="checkbox" id="notificationToggle">
          <label for="notificationToggle" class="icon-button"><i class="fa-regular fa-bell"></i></label>
          <div class="notification-panel"><h3>Notifikasi</h3><div class="empty-notification"><p>Belum ada notifikasi baru</p></div></div>
        </div>
        <div class="profile" id="profileBtn">
          <div class="avatar" id="headerAvatar" style="<?php echo $avatar_style; ?>"><?php echo $avatar_teks; ?></div>
          <div class="profile-info"><strong id="namaDashboard"><?php echo $nama_aman; ?></strong><span>Admin Sistem</span></div>
          <i class="fa-solid fa-chevron-down"></i>
          <div class="profile-dropdown" id="profileDropdown"><a href="pengaturan.php">Pengaturan</a><a href="logout.php">Logout</a></div>
        </div>
      </div>
    </header>

    <section class="welcome">
      <div><h2>Data Disposisi</h2><p>Pantau penerusan dan tindak lanjut surat.</p></div>
      <div class="date-chip"><i class="fa-regular fa-calendar"></i><span id="currentDate">1 Desember 2026</span></div>
    </section>

    <section class="table-card" id="cardDisposisi" data-jumlah="<?php echo (int)$jumlah; ?>">
      <div class="table-heading">
        <div><h2>Daftar Disposisi</h2><p>Daftar surat yang telah diteruskan.</p></div>
        <span class="stat-note">Total: <strong><?php echo (int)$jumlah; ?></strong> disposisi</span>
      </div>
      <div class="page-actions">
        <label class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="searchInput" placeholder="Cari nomor surat, tujuan, atau keterangan..."></label>
        <button type="button" class="add-button" onclick="bukaTambah()"><i class="fa-solid fa-plus"></i> Tambah Disposisi</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>NO</th><th>NOMOR SURAT</th><th>DITERUSKAN KE</th><th>TANGGAL</th><th>KETERANGAN</th><th>AKSI</th></tr></thead>
          <tbody id="tbodyDisposisi">
          <?php $no = 1; foreach ($rows as $s): ?>
            <?php
              $nomor = '-'; $tujuan = '-'; $tanggal = '-'; $ket = '-';
              if ($colNomor) { foreach ($s as $k => $v) { if (strtolower($k) === $colNomor) $nomor = $v; } }
              if ($colTujuan) { foreach ($s as $k => $v) { if (strtolower($k) === $colTujuan) $tujuan = $v; } }
              if ($colTanggal) { foreach ($s as $k => $v) { if (strtolower($k) === $colTanggal) $tanggal = $v; } }
              if ($colKet) { foreach ($s as $k => $v) { if (strtolower($k) === $colKet) $ket = $v; } }
              $id = (int)($s[$colId] ?? $s['id'] ?? 0);
              if ($nomor === '' || $nomor === null) $nomor = '-';
              if ($tujuan === '' || $tujuan === null) $tujuan = '-';
              if ($ket === '' || $ket === null) $ket = '-';

              $noTampil = htmlspecialchars((string)$nomor, ENT_QUOTES, 'UTF-8');
              $tujuanTampil = htmlspecialchars((string)$tujuan, ENT_QUOTES, 'UTF-8');
              $tglTampil = htmlspecialchars((string)$tanggal, ENT_QUOTES, 'UTF-8');
              $ketTampil = htmlspecialchars((string)$ket, ENT_QUOTES, 'UTF-8');
            ?>
            <tr>
              <td><?php echo str_pad($no++, 2, '0', STR_PAD_LEFT); ?></td>
              <td><?php echo $noTampil; ?></td>
              <td><?php echo $tujuanTampil; ?></td>
              <td><?php echo $tglTampil; ?></td>
              <td class="description-cell"><?php echo $ketTampil; ?></td>
              <td>
                <div class="action-buttons">
                  <button type="button" class="btn-lihat" data-nomor="<?php echo $noTampil; ?>" data-tujuan="<?php echo $tujuanTampil; ?>" data-tanggal="<?php echo $tglTampil; ?>" data-ket="<?php echo $ketTampil; ?>"><i class="fa-regular fa-eye"></i></button>
                  <button type="button" class="btn-edit" data-id="<?php echo $id; ?>" data-nomor="<?php echo $noTampil; ?>" data-tujuan="<?php echo $tujuanTampil; ?>" data-tanggal="<?php echo $tglTampil; ?>" data-ket="<?php echo $ketTampil; ?>"><i class="fa-regular fa-pen-to-square"></i></button>
                  <a class="del btn-hapus-row" href="javascript:void(0)" data-id="<?php echo $id; ?>" data-nomor="<?php echo $noTampil; ?>"><i class="fa-regular fa-trash-can"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if ($jumlah == 0): ?>
            <tr><td colspan="6" style="text-align:center;padding:20px;">Belum ada disposisi.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="table-footer"><span id="tableInfo">Menampilkan <?php echo (int)$jumlah; ?> disposisi</span></div>
    </section>
    <footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
  </main>

  <div class="modal-overlay" id="modalLihat">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="tutupModal('modalLihat')">&times;</button>
      <p>DETAIL DISPOSISI</p>
      <h3 id="vNomor">-</h3>
      <div class="detail-row"><b>Diteruskan Ke</b><span id="vTujuan">-</span></div>
      <div class="detail-row"><b>Tanggal</b><span id="vTanggal">-</span></div>
      <p><b>Keterangan:</b><br><span id="vKet">-</span></p>
    </div>
  </div>

  <div class="modal-overlay" id="modalForm">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="tutupModal('modalForm')">&times;</button>
      <h3 id="judulForm">Tambah Disposisi</h3>
      <form method="POST">
        <input type="hidden" name="id" id="fId" value="0">
        <div class="form-group"><label>Nomor Surat</label><input name="nomor" id="fNomor" placeholder="Masukkan nomor surat, contoh: 001/SM/I/2026" required></div>
        <div class="form-group"><label>Diteruskan Ke</label><input name="tujuan" id="fTujuan" placeholder="Masukkan tujuan disposisi, contoh: Kepala Sekolah" required></div>
        <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" id="fTanggal" required></div>
        <div class="form-group"><label>Keterangan</label><textarea name="ket" id="fKet" rows="3" placeholder="Masukkan keterangan atau tindak lanjut disposisi..." required></textarea></div>
        <div class="btn-row">
          <button type="button" class="btn-batal" onclick="tutupModal('modalForm')">Batal</button>
          <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal-overlay" id="modalHapus">
    <div class="modal-box" style="text-align:center;">
      <h3>Yakin mau hapus?</h3>
      <p>Disposisi <b id="hapusNomor">-</b> akan dihapus permanen.</p>
      <div class="btn-row" style="justify-content:center;">
        <button type="button" class="btn-batal" onclick="tutupModal('modalHapus')">Batal</button>
        <a class="btn-hapus" id="btnHapusFix" href="#">Ya, Hapus</a>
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

    const pb = document.getElementById('profileBtn');
    const dd = document.getElementById('profileDropdown');
    pb.addEventListener('click', function (e) {
      e.stopPropagation();
      dd.classList.toggle('show');
    });
    document.addEventListener('click', function () {
      dd.classList.remove('show');
    });

    function tutupModal(id) {
      document.getElementById(id).classList.remove('show');
    }
    document.querySelectorAll('.modal-overlay').forEach(function (m) {
      m.addEventListener('click', function (e) {
        if (e.target === m) m.classList.remove('show');
      });
    });

    function bukaTambah() {
      document.getElementById('judulForm').textContent = 'Tambah Disposisi';
      document.getElementById('fId').value = 0;
      ['fNomor', 'fTujuan', 'fTanggal', 'fKet'].forEach(function (id) {
        document.getElementById(id).value = '';
      });
      document.getElementById('modalForm').classList.add('show');
    }

    document.querySelectorAll('.btn-lihat').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('vNomor').textContent = this.dataset.nomor || '-';
        document.getElementById('vTujuan').textContent = this.dataset.tujuan || '-';
        document.getElementById('vTanggal').textContent = this.dataset.tanggal || '-';
        document.getElementById('vKet').textContent = this.dataset.ket || '-';
        document.getElementById('modalLihat').classList.add('show');
      });
    });

    document.querySelectorAll('.btn-edit').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('judulForm').textContent = 'Edit Disposisi';
        document.getElementById('fId').value = this.dataset.id || 0;
        document.getElementById('fNomor').value = this.dataset.nomor === '-' ? '' : (this.dataset.nomor || '');
        document.getElementById('fTujuan').value = this.dataset.tujuan === '-' ? '' : (this.dataset.tujuan || '');
        document.getElementById('fTanggal').value = this.dataset.tanggal === '-' ? '' : (this.dataset.tanggal || '');
        document.getElementById('fKet').value = this.dataset.ket === '-' ? '' : (this.dataset.ket || '');
        document.getElementById('modalForm').classList.add('show');
      });
    });

    document.querySelectorAll('.btn-hapus-row').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('hapusNomor').textContent = this.dataset.nomor || '-';
        document.getElementById('btnHapusFix').href = 'disposisi.php?hapus=' + (this.dataset.id || 0);
        document.getElementById('modalHapus').classList.add('show');
      });
    });

    const totalDisposisi = document.getElementById('cardDisposisi').dataset.jumlah || '0';
    document.getElementById('searchInput').addEventListener('input', function () {
      const k = this.value.toLowerCase();
      let t = 0;
      document.querySelectorAll('#tbodyDisposisi tr').forEach(function (r) {
        const c = r.textContent.toLowerCase().includes(k);
        r.hidden = !c;
        if (c) t++;
      });
      document.getElementById('tableInfo').textContent = 'Menampilkan ' + t + ' dari ' + totalDisposisi + ' disposisi';
    });
  </script>
</body>
</html>