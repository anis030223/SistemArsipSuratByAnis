<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.html"); exit; }
$active = 'laporan';
include 'koneksi.php';

$masuk = [];
$q = mysqli_query($koneksi, "SELECT * FROM surat_masuk ORDER BY id DESC");
if ($q) {
  while ($r = mysqli_fetch_assoc($q)) $masuk[] = $r;
}

$keluar = [];
$q = mysqli_query($koneksi, "SELECT * FROM surat_keluar ORDER BY id DESC");
if ($q) {
  while ($r = mysqli_fetch_assoc($q)) $keluar[] = $r;
}

function ambil($r, $keys, $default = '-') {
  foreach ($keys as $k) {
    if (isset($r[$k]) && $r[$k] !== '') return $r[$k];
  }
  return $default;
}

function siapin($list, $tipe) {
  $out = [];
  foreach ($list as $r) {
    $out[] = [
      'nomor' => ambil($r, ['nomor_surat', 'no_surat']),
      'tanggal' => ambil($r, ['tanggal_surat', 'tanggal_masuk', 'tanggal_terima', 'tanggal']),
      'perihal' => ambil($r, ['perihal', 'hal']),
      'pihak' => $tipe === 'masuk'
        ? ambil($r, ['pengirim', 'asal_surat', 'pengirim_surat', 'dari'])
        : ambil($r, ['tujuan', 'kepada', 'tujuan_surat']),
    ];
  }
  return $out;
}

$masukSiap = siapin($masuk, 'masuk');
$keluarSiap = siapin($keluar, 'keluar');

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

$jsonMasuk = htmlspecialchars(json_encode($masukSiap), ENT_QUOTES, 'UTF-8');
$jsonKeluar = htmlspecialchars(json_encode($keluarSiap), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan - ARSIPKU</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    *{box-sizing:border-box} body{margin:0;overflow-x:hidden}
    .sidebar{width:260px!important}.main-content{margin-left:260px!important;width:calc(100% - 260px)!important;padding:22px 24px!important}
    .topbar{display:flex!important;justify-content:space-between!important}.topbar-right{display:flex!important;gap:14px!important;margin-left:auto!important}
    .welcome{display:flex!important;justify-content:space-between!important;align-items:center!important}
    @media(max-width:900px){.main-content{margin-left:0!important;width:100%!important}}
    .report-area{margin-top:28px}.report-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px}
    .report-option{width:100%;text-align:left;cursor:pointer;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:25px;display:flex;align-items:center;gap:18px;font:inherit}
    .report-option:hover{border-color:#93c5fd;transform:translateY(-2px)}.report-option.selected{border:2px solid #1e3a8a;background:#f8faff}
    .report-option .option-icon{width:56px;height:56px;flex:0 0 56px;border-radius:14px;display:grid;place-items:center;font-size:23px;color:#1e3a8a;background:#eff6ff}
    .report-option h2{margin:0 0 6px;font-size:17px}.report-option p{margin:0;color:#64748b;font-size:13px}
    .show-icon{margin-left:auto;width:42px;height:42px;flex:0 0 42px;border-radius:50%;display:grid;place-items:center;background:#1e3a8a;color:#fff;font-size:16px}
    .report-actions{display:flex;justify-content:space-between;gap:10px;margin-top:22px}
    .btn-back{border:1px solid #e5e7eb;border-radius:9px;padding:12px 18px;cursor:pointer;background:#fff;font-weight:600}
    .print-report-btn{border:0;border-radius:9px;padding:12px 20px;cursor:pointer;background:#1e3a8a;color:#fff;font-weight:600}
    .print-report-btn:disabled{background:#cbd5e1;cursor:not-allowed}
    .preview-box{display:none;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px;margin-top:20px}.preview-box.show{display:block}
    .preview-box table{width:100%;border-collapse:collapse;font-size:13px}.preview-box th,.preview-box td{border:1px solid #e5e7eb;padding:10px;text-align:left}.preview-box th{background:#f8fafc}
    .profile{position:relative;cursor:pointer}.profile-dropdown{display:none;position:absolute;top:60px;right:0;background:white;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:200px;padding:8px;z-index:1000}
    .profile-dropdown.show{display:block}.profile-dropdown a{display:flex;gap:10px;padding:12px;border-radius:8px;text-decoration:none;color:#333;font-size:14px}
    .avatar{background-size:cover!important;background-position:center!important}
    @media(max-width:760px){.report-options{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <?php include "sidebar.php"; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
        <div><p class="eyebrow">Halaman</p><h1>Laporan</h1></div>
      </div>
      <div class="topbar-right">
        <div class="profile" id="profileBtn">
          <div class="avatar" id="headerAvatar" style="<?php echo $avatar_style; ?>"><?php echo $avatar_teks; ?></div>
          <div class="profile-info"><strong id="namaDashboard"><?php echo $nama_aman; ?></strong><span>Admin Sistem</span></div>
          <i class="fa-solid fa-chevron-down"></i>
          <div class="profile-dropdown" id="profileDropdown"><a href="pengaturan.php">Pengaturan</a><a href="logout.php">Logout</a></div>
        </div>
      </div>
    </header>

    <section class="welcome">
      <div><h2>Laporan Surat</h2><p>Pilih salah satu laporan untuk ditampilkan.</p></div>
      <div class="date-chip"><i class="fa-regular fa-calendar"></i><span id="currentDate"></span></div>
    </section>

    <section class="report-area" id="reportArea" data-masuk="<?php echo $jsonMasuk; ?>" data-keluar="<?php echo $jsonKeluar; ?>">
      <div class="report-options" id="reportOptions">
        <button type="button" class="report-option" data-report="masuk">
          <span class="option-icon"><i class="fa-solid fa-envelope-open-text"></i></span>
          <span><h2>Laporan Surat Masuk</h2><p>Total <?php echo count($masukSiap); ?> surat.</p></span>
          <span class="show-icon" title="Tampilkan"><i class="fa-solid fa-eye"></i></span>
        </button>
        <button type="button" class="report-option" data-report="keluar">
          <span class="option-icon"><i class="fa-solid fa-paper-plane"></i></span>
          <span><h2>Laporan Surat Keluar</h2><p>Total <?php echo count($keluarSiap); ?> surat.</p></span>
          <span class="show-icon" title="Tampilkan"><i class="fa-solid fa-eye"></i></span>
        </button>
      </div>

      <div class="preview-box" id="previewBox">
        <h3 id="previewTitle">Laporan</h3>
        <p id="previewSub"></p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>NO</th><th>NOMOR SURAT</th><th>TANGGAL</th><th>PERIHAL</th><th id="previewPartyHead">PENGIRIM</th></tr></thead>
            <tbody id="previewBody"></tbody>
          </table>
        </div>
        <p id="previewTotal" style="text-align:right;font-weight:600"></p>
      </div>

      <div class="report-actions" id="reportActions" style="display:none">
        <button type="button" class="btn-back" id="btnBack"><i class="fa-solid fa-arrow-left"></i> Kembali</button>
        <button type="button" class="print-report-btn" id="printReport"><i class="fa-solid fa-print"></i> Cetak Laporan</button>
      </div>
    </section>

    <footer>© 2026 <strong>ARSIPKU</strong> · Sistem Arsip Surat By Anis</footer>
  </main>

  <script>
    const reportArea = document.getElementById('reportArea');
    let dataMasuk = [];
    let dataKeluar = [];
    try {
      dataMasuk = JSON.parse(reportArea.dataset.masuk || '[]');
      dataKeluar = JSON.parse(reportArea.dataset.keluar || '[]');
    } catch (e) {
      dataMasuk = [];
      dataKeluar = [];
    }
    const dataLaporan = {
      masuk: dataMasuk,
      keluar: dataKeluar
    };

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

    let selectedReport = null;
    const optionsBox = document.getElementById('reportOptions');
    const previewBox = document.getElementById('previewBox');
    const actionsBox = document.getElementById('reportActions');
    const printBtn = document.getElementById('printReport');

    function tampilkanPreview() {
      if (!selectedReport) return;
      const isMasuk = selectedReport === 'masuk';
      const list = dataLaporan[selectedReport] || [];
      document.getElementById('previewTitle').textContent = isMasuk ? 'Laporan Surat Masuk' : 'Laporan Surat Keluar';
      document.getElementById('previewSub').textContent = 'Menampilkan ' + list.length + ' surat • ' + new window.Date().toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      document.getElementById('previewPartyHead').textContent = isMasuk ? 'PENGIRIM' : 'TUJUAN';
      document.getElementById('previewBody').innerHTML = list.length
        ? list.map(function (d, i) {
            return '<tr><td>' + (i + 1) + '</td><td>' + d.nomor + '</td><td>' + d.tanggal + '</td><td>' + d.perihal + '</td><td>' + d.pihak + '</td></tr>';
          }).join('')
        : '<tr><td colspan="5" style="text-align:center;color:#64748b">Belum ada data</td></tr>';
      document.getElementById('previewTotal').textContent = 'Total: ' + list.length + ' surat';
      optionsBox.style.display = 'none';
      previewBox.classList.add('show');
      actionsBox.style.display = 'flex';
    }

    document.querySelectorAll('.report-option').forEach(function (o) {
      o.addEventListener('click', function () {
        document.querySelectorAll('.report-option').forEach(function (i) {
          i.classList.remove('selected');
        });
        o.classList.add('selected');
        selectedReport = o.dataset.report;
        tampilkanPreview();
      });
    });

    document.getElementById('btnBack').addEventListener('click', function () {
      selectedReport = null;
      document.querySelectorAll('.report-option').forEach(function (i) {
        i.classList.remove('selected');
      });
      previewBox.classList.remove('show');
      actionsBox.style.display = 'none';
      optionsBox.style.display = 'grid';
    });

    printBtn.addEventListener('click', function () {
      if (!selectedReport) return;
      const isMasuk = selectedReport === 'masuk';
      const title = isMasuk ? 'Laporan Surat Masuk' : 'Laporan Surat Keluar';
      const party = isMasuk ? 'Pengirim' : 'Tujuan';
      const list = dataLaporan[selectedReport] || [];
      const rows = list.map(function (d, i) {
        return '<tr><td>' + (i + 1) + '</td><td>' + d.nomor + '</td><td>' + d.tanggal + '</td><td>' + d.perihal + '</td><td>' + d.pihak + '</td></tr>';
      }).join('');
      const w = window.open('', '_blank');
      if (!w) {
        alert('Izinkan pop-up di browser');
        return;
      }
      w.document.write('<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' + title + '</title><style>body{font-family:Arial;padding:35px}h1{text-align:center}.sub{text-align:center;margin-bottom:28px;color:#555}table{width:100%;border-collapse:collapse}th,td{border:1px solid #777;padding:10px}th{background:#eee}.foot{margin-top:30px;text-align:right}</style></head><body><h1>' + title.toUpperCase() + '</h1><div class="sub">ARSIPKU — Sistem Arsip Surat<br>Dicetak: ' + new window.Date().toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      }) + '</div><table><thead><tr><th>No.</th><th>Nomor Surat</th><th>Tanggal</th><th>Perihal</th><th>' + party + '</th></tr></thead><tbody>' + (rows || '<tr><td colspan="5" style="text-align:center">Tidak ada data</td></tr>') + '</tbody></table><div class="foot">Total: ' + list.length + ' surat<br><br><br>__________________<br>Administrator</div><script>window.onload=()=>window.print();<\/script></body></html>');
      w.document.close();
    });
  </script>
</body>
</html>