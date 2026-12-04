<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
  header("Location: login.html");
  exit;
}
include 'koneksi.php';

// === HITUNG DARI DATABASE ===
$qMasuk = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat_masuk");
$angkaMasuk = ($qMasuk && $r = mysqli_fetch_assoc($qMasuk)) ? (int)$r['total'] : 0;

$qKeluar = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat_keluar");
$angkaKeluar = ($qKeluar && $r = mysqli_fetch_assoc($qKeluar)) ? (int)$r['total'] : 0;

$qDisposisi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM disposisi");
$angkaDisposisi = ($qDisposisi && $r = mysqli_fetch_assoc($qDisposisi)) ? (int)$r['total'] : 0;

$qArsip = @mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM arsip");
$angkaArsip = ($qArsip && $r = mysqli_fetch_assoc($qArsip)) ? (int)$r['total'] : 0;

$total = $angkaMasuk + $angkaKeluar;

// === AMBIL PROFIL TERBARU DARI DATABASE (SAMA SEPERTI PENGATURAN.PHP) ===
$nama_profil = $_SESSION['nama'] ?? 'Administrator';
$foto_profil = $_SESSION['foto'] ?? '';
$uid = (int)($_SESSION['id'] ?? $_SESSION['user_id'] ?? 0);

if ($uid > 0 && isset($koneksi)) {
  $qu = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$uid' LIMIT 1");
  if (!$qu || mysqli_num_rows($qu) == 0) {
    $qu = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$uid' LIMIT 1");
  }
  if ($qu && $ru = mysqli_fetch_assoc($qu)) {
    foreach (['nama', 'nama_lengkap'] as $kolomNama) {
      if (isset($ru[$kolomNama]) && trim((string)$ru[$kolomNama]) !== '') {
        $nama_profil = (string)$ru[$kolomNama];
        break;
      }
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

// === SURAT TERBARU ===
$qTerbaru = mysqli_query($koneksi, "
  (SELECT nomor_surat, perihal, asal_surat AS asal, tanggal_surat, 'Masuk' AS jenis, 'Selesai' AS status, keterangan FROM surat_masuk)
  UNION ALL
  (SELECT nomor_surat, perihal, tujuan AS asal, tanggal_surat, 'Keluar' AS jenis, 'Diproses' AS status, keterangan FROM surat_keluar)
  ORDER BY tanggal_surat DESC LIMIT 5
");
$terbaruRows = [];
if ($qTerbaru) {
  while ($row = mysqli_fetch_assoc($qTerbaru)) {
    $terbaruRows[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Sistem Arsip Surat</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body { margin: 0; overflow-x: hidden; }
    a.stat-card, a.stat-card * { text-decoration: none !important; color: inherit; }
    .stat-card { cursor: pointer; display: block; padding: 16px !important; }
    tbody tr { cursor: pointer; }
    tbody tr:hover { background: #f0f6ff; }
    .notification-wrapper { position: relative !important; }
    .notification-panel { position: absolute !important; top: 55px !important; right: 0 !important; left: auto !important; transform: none !important; width: 280px !important; margin: 0 !important; z-index: 999 !important; }
    .profile { position: relative; cursor: pointer; display: flex; align-items: center; gap: 10px; }
    .profile-info { max-width: none !important; width: auto !important; overflow: visible !important; }
    .profile-info strong { max-width: none !important; width: auto !important; overflow: visible !important; text-overflow: unset !important; white-space: nowrap !important; }
    .profile .fa-chevron-down { font-size: 14px !important; color: #111827 !important; }
    .profile-dropdown { display: none; position: absolute; top: 60px; right: 0; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); width: 200px; padding: 8px; z-index: 1000; }
    .profile-dropdown.show { display: block; }
    .profile-dropdown a { display: flex; align-items: center; gap: 10px; padding: 12px; border-radius: 8px; text-decoration: none; color: #333; font-size: 14px; }
    .profile-dropdown a:hover { background: #fef2f2; color: #ef4444; }
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center; padding: 20px; }
    .modal-overlay.show { display: flex; }
    .modal-box { background: white; width: 100%; max-width: 500px; border-radius: 16px; padding: 24px; position: relative; }
    .modal-close { position: absolute; top: 15px; right: 18px; border: none; background: none; font-size: 20px; cursor: pointer; }
    .modal-box h3 { margin: 0 0 5px; }
    .modal-box .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; font-size: 14px; }
    .modal-box .detail-row b { color: #666; }
    .sidebar { width: 260px !important; flex-shrink: 0; }
    .main-content { margin-left: 260px !important; width: calc(100% - 260px) !important; max-width: calc(100% - 260px) !important; padding: 22px 24px !important; }
    .topbar { display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100% !important; }
    .topbar-right { display: flex !important; align-items: center !important; gap: 14px !important; margin-left: auto !important; }
    .welcome, .stats-grid, .table-card { width: 100% !important; max-width: 100% !important; }
    .welcome { display: flex !important; justify-content: space-between !important; align-items: center !important; }
    .stats-grid { display: grid !important; grid-template-columns: repeat(4, 1fr) !important; gap: 14px !important; }
    .table-wrap { overflow-x: auto; }
    .avatar { background-size: cover !important; background-position: center !important; }
    @media (max-width: 900px) {
      .sidebar { width: 260px !important; }
      .main-content { margin-left: 0 !important; width: 100% !important; max-width: 100% !important; }
      .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
    }
  </style>
</head>
<body>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="brand-logo"><i class="fa-solid fa-folder-open"></i></div>
      <div class="brand-text"><h2>ARSIPKU</h2><span>Sistem Arsip Surat By Anis</span></div>
    </div>
    <div class="menu-label">MENU UTAMA</div>
    <nav class="navigation">
      <a class="nav-link active" href="index.php"><i class="fa-solid fa-house"></i>Dashboard</a>
      <a class="nav-link" href="surat-masuk.php"><i class="fa-solid fa-envelope-open-text"></i>Surat Masuk</a>
      <a class="nav-link" href="surat-keluar.php"><i class="fa-solid fa-paper-plane"></i>Surat Keluar</a>
      <a class="nav-link" href="disposisi.php"><i class="fa-solid fa-share-nodes"></i>Disposisi</a>
      <a class="nav-link" href="arsip.php"><i class="fa-solid fa-box-archive"></i>Arsip</a>
      <a class="nav-link" href="laporan.php"><i class="fa-solid fa-chart-column"></i>Laporan</a>
      <a class="nav-link" href="pengaturan.php"><i class="fa-solid fa-gear"></i><span>Pengaturan</span></a>
    </nav>
    <a href="https://wa.me/6287824465722" target="_blank" style="color:white; text-decoration:none;">
      <div class="sidebar-bottom">
        <div class="help-icon"><i class="fa-regular fa-circle-question"></i></div>
        <div><strong>Butuh bantuan?</strong><span>Hubungi administrator</span></div>
      </div>
    </a>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
        <div><p class="eyebrow">HALO, SELAMAT DATANG</p><h1>Dashboard</h1></div>
      </div>
      <div class="topbar-right">
        <div class="notification-wrapper">
          <input type="checkbox" id="notificationToggle">
          <label for="notificationToggle" class="icon-button"><i class="fa-regular fa-bell"></i></label>
          <div class="notification-panel"><h3>Notifikasi</h3><div class="empty-notification"><i class="fa-regular fa-bell"></i><p>Belum ada notifikasi baru</p></div></div>
        </div>
        <div class="profile" id="profileBtn">
          <div class="avatar" id="avatarNama" style="<?php echo $style_avatar; ?>"><?php echo $isi_avatar; ?></div>
          <div class="profile-info"><strong id="namaDashboard"><?php echo $nama_aman; ?></strong><span>Admin Sistem</span></div>
          <i class="fa-solid fa-chevron-down profile-chevron"></i>
          <div class="profile-dropdown" id="profileDropdown">
            <a href="pengaturan.php"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
          </div>
        </div>
      </div>
    </header>

    <section class="welcome" id="welcomeSection" data-nama="<?php echo $nama_aman; ?>">
      <div><h2 id="sapaanNama">Halo, <?php echo $nama_aman; ?></h2><p>Pantau dan kelola seluruh surat dalam satu tempat.</p></div>
      <div class="date-chip"><i class="fa-regular fa-calendar"></i><span id="currentDate">1 Desember 2026</span></div>
    </section>

    <section class="stats-grid">
      <a href="surat-masuk.php" class="stat-card"><div class="stat-top"><div class="stat-icon blue"><i class="fa-solid fa-envelope-open-text"></i></div><span class="stat-trend"><i class="fa-solid fa-arrow-up"></i> 12%</span></div><p>Total Surat Masuk</p><h3><?php echo $angkaMasuk; ?></h3><span class="stat-note">Dari seluruh periode</span></a>
      <a href="surat-keluar.php" class="stat-card"><div class="stat-top"><div class="stat-icon purple"><i class="fa-solid fa-paper-plane"></i></div><span class="stat-trend"><i class="fa-solid fa-arrow-up"></i> 8%</span></div><p>Total Surat Keluar</p><h3><?php echo $angkaKeluar; ?></h3><span class="stat-note">Dari seluruh periode</span></a>
      <a href="disposisi.php" class="stat-card"><div class="stat-top"><div class="stat-icon orange"><i class="fa-solid fa-share-nodes"></i></div><span class="stat-today">Hari ini</span></div><p>Disposisi</p><h3><?php echo $angkaDisposisi; ?></h3><span class="stat-note">Surat yang didisposisikan</span></a>
      <a href="arsip.php" class="stat-card"><div class="stat-top"><div class="stat-icon green"><i class="fa-solid fa-box-archive"></i></div><span class="stat-trend"><i class="fa-solid fa-arrow-up"></i> 5%</span></div><p>Total Arsip</p><h3><?php echo $angkaArsip; ?></h3><span class="stat-note">Surat tersimpan di Arsip</span></a>
    </section>

    <section class="table-card">
      <div class="table-heading"><div><h2>Surat Terbaru</h2><p>Daftar 5 surat yang terakhir ditambahkan.</p></div></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>NO.</th><th>NOMOR SURAT</th><th>PERIHAL</th><th>ASAL / TUJUAN</th><th>TANGGAL</th><th>JENIS</th><th>STATUS</th></tr></thead>
          <tbody>
            <?php $no = 1; foreach ($terbaruRows as $s): ?>
            <?php
              $isMasuk = (($s['jenis'] ?? '') === 'Masuk');
              $kelasJenis = $isMasuk ? 'type incoming' : 'type outgoing';
              $isSelesai = (($s['status'] ?? '') === 'Selesai');
              $kelasStatus = $isSelesai ? 'status done' : 'status process';
            ?>
            <tr
              data-nomor="<?php echo htmlspecialchars($s['nomor_surat'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-perihal="<?php echo htmlspecialchars($s['perihal'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-asal="<?php echo htmlspecialchars($s['asal'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-tanggal="<?php echo htmlspecialchars($s['tanggal_surat'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-jenis="<?php echo htmlspecialchars($s['jenis'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-status="<?php echo htmlspecialchars($s['status'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
              data-ket="<?php echo htmlspecialchars($s['keterangan'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>"
            >
              <td><?php echo str_pad($no++, 2, '0', STR_PAD_LEFT); ?></td>
              <td class="letter-number"><?php echo htmlspecialchars($s['nomor_surat'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($s['perihal'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($s['asal'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($s['tanggal_surat'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><span class="<?php echo $kelasJenis; ?>"><?php echo htmlspecialchars($s['jenis'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span></td>
              <td><span class="<?php echo $kelasStatus; ?>"><?php echo htmlspecialchars($s['status'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="table-footer"><span>Menampilkan <?php echo min(5, $total); ?> dari <?php echo $total; ?> surat</span></div>
    </section>

    <footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
  </main>

  <div class="modal-overlay" id="modalSurat">
    <div class="modal-box">
      <button type="button" class="modal-close" id="closeModal">&times;</button>
      <p style="color:#4f46e5; font-weight:bold; font-size:12px;">DETAIL SURAT</p>
      <h3 id="mPerihal">-</h3>
      <div class="detail-row"><b>Nomor Surat</b><span id="mNomor">-</span></div>
      <div class="detail-row"><b>Asal / Tujuan</b><span id="mAsal">-</span></div>
      <div class="detail-row"><b>Tanggal</b><span id="mTanggal">-</span></div>
      <div class="detail-row"><b>Jenis</b><span id="mJenis">-</span></div>
      <div class="detail-row"><b>Status</b><span id="mStatus">-</span></div>
      <p><b>Keterangan:</b><br><span id="mKet">-</span></p>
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

    const modal = document.getElementById('modalSurat');
    document.querySelectorAll('tbody tr[data-nomor]').forEach(function (row) {
      row.addEventListener('click', function () {
        document.getElementById('mNomor').textContent = row.dataset.nomor || '-';
        document.getElementById('mPerihal').textContent = row.dataset.perihal || '-';
        document.getElementById('mAsal').textContent = row.dataset.asal || '-';
        document.getElementById('mTanggal').textContent = row.dataset.tanggal || '-';
        document.getElementById('mJenis').textContent = row.dataset.jenis || '-';
        document.getElementById('mStatus').textContent = row.dataset.status || '-';
        document.getElementById('mKet').textContent = row.dataset.ket || '-';
        modal.classList.add('show');
      });
    });

    document.getElementById('closeModal').addEventListener('click', function () {
      modal.classList.remove('show');
    });
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.classList.remove('show');
    });
  </script>
</body>
</html>