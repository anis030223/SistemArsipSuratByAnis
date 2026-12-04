<?php
// sidebar.php - CUMA SIDEBAR, JANGAN ISI HALAMAN LAIN DI SINI!
$namaSide = $_SESSION['nama'] ?? 'Administrator';
$inisialSide = 'AD';
$parts = explode(' ', trim($namaSide));
if(count($parts) >= 2) $inisialSide = strtoupper(substr($parts[0],0,1).substr($parts[1],0,1));
else $inisialSide = strtoupper(substr($namaSide,0,2));
$active = $active ?? '';
?>
<aside class="sidebar" id="sidebar">
  <div class="brand"><div class="brand-logo"><i class="fa-solid fa-folder-open"></i></div><div class="brand-text"><h2>ARSIPKU</h2><span>Sistem Arsip Surat By Anis</span></div></div>
  <div class="menu-label">MENU UTAMA</div>
  <nav class="navigation">
    <a class="nav-link <?= $active=='dashboard'?'active':''; ?>" href="index.php"><i class="fa-solid fa-house"></i>Dashboard</a>
    <a class="nav-link <?= $active=='surat-masuk'?'active':''; ?>" href="surat-masuk.php"><i class="fa-solid fa-envelope-open-text"></i>Surat Masuk</a>
    <a class="nav-link <?= $active=='surat-keluar'?'active':''; ?>" href="surat-keluar.php"><i class="fa-solid fa-paper-plane"></i>Surat Keluar</a>
    <a class="nav-link <?= $active=='disposisi'?'active':''; ?>" href="disposisi.php"><i class="fa-solid fa-share-nodes"></i>Disposisi</a>
    <a class="nav-link <?= $active=='arsip'?'active':''; ?>" href="arsip.php"><i class="fa-solid fa-box-archive"></i>Arsip</a>
    <a class="nav-link <?= $active=='laporan'?'active':''; ?>" href="laporan.php"><i class="fa-solid fa-chart-column"></i>Laporan</a>
    <a class="nav-link <?= $active=='pengaturan'?'active':''; ?>" href="pengaturan.php"><i class="fa-solid fa-gear"></i>Pengaturan</a>
  </nav>
  <a href="https://wa.me/6287824465722" target="_blank" style="color:white; text-decoration:none;"><div class="sidebar-bottom"><div class="help-icon"><i class="fa-regular fa-circle-question"></i></div><div><strong>Butuh bantuan?</strong><span>Hubungi administrator</span></div></div></a>
</aside>