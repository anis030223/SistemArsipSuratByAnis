<?php
session_start();
include 'koneksi.php';

$id = $_POST['id'] ?? 0;
// Terima nama apa pun yang dikirim form, biar gak kosong lagi
$nomor = $_POST['nomor'] ?? $_POST['nomor_surat'] ?? '';
$tanggal = $_POST['tanggal'] ?? $_POST['tanggal_surat'] ?? '';
$pengirim = $_POST['pengirim'] ?? $_POST['asal'] ?? $_POST['asal_surat'] ?? '';
$perihal = $_POST['perihal'] ?? '';
$ket = $_POST['ket'] ?? $_POST['keterangan'] ?? '';

$nomor = mysqli_real_escape_string($koneksi, $nomor);
$tanggal = mysqli_real_escape_string($koneksi, $tanggal);
$pengirim = mysqli_real_escape_string($koneksi, $pengirim);
$perihal = mysqli_real_escape_string($koneksi, $perihal);
$ket = mysqli_real_escape_string($koneksi, $ket);
$id = (int)$id;

if ($id > 0) {
  mysqli_query($koneksi, "UPDATE surat_masuk SET nomor_surat='$nomor', tanggal_surat='$tanggal', asal_surat='$pengirim', perihal='$perihal', keterangan='$ket' WHERE id=$id");
}
header("Location: surat-masuk.php");
exit;
?>

