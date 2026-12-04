<?php
include 'koneksi.php';

$nomor = mysqli_real_escape_string($koneksi, $_POST['nomor_surat']);
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_surat']);
$pengirim = mysqli_real_escape_string($koneksi, $_POST['asal_surat'] ?? $_POST['pengirim'] ?? '');
$perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
$keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

mysqli_query($koneksi, "INSERT INTO surat_masuk (nomor_surat, tanggal_surat, asal_surat, perihal, keterangan) VALUES ('$nomor', '$tanggal', '$pengirim', '$perihal', '$keterangan')");

header("Location: surat-masuk.php");
exit;
?>