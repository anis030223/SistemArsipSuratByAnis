
<?php

include 'koneksi.php';

// Memastikan halaman menerima data POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: surat-masuk.php");
    exit;
}

// Mengambil dan mengamankan data
$nomor = mysqli_real_escape_string($koneksi, $_POST['nomor_surat'] ?? '');
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_surat'] ?? '');
$asal = mysqli_real_escape_string($koneksi, $_POST['asal_surat'] ?? '');
$perihal = mysqli_real_escape_string($koneksi, $_POST['perihal'] ?? '');
$keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan'] ?? '');

// Memastikan data wajib tidak kosong
if ($nomor == '' || $tanggal == '' || $asal == '' || $perihal == '') {
    die("Data surat masuk belum lengkap.");
}

// Menyimpan data ke database
$q = mysqli_query($koneksi, "
    INSERT INTO surat_masuk
    (nomor_surat, tanggal_surat, asal_surat, perihal, keterangan)
    VALUES
    ('$nomor', '$tanggal', '$asal', '$perihal', '$keterangan')
");

// Memeriksa hasil penyimpanan
if (!$q) {
    die("ERROR SURAT MASUK: " . mysqli_error($koneksi));
}

// Jika berhasil, kembali ke halaman surat masuk
header("Location: surat-masuk.php");
exit;

?>
