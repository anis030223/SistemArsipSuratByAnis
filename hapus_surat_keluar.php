<?php
include 'koneksi.php';
mysqli_query($koneksi, "DELETE FROM surat_keluar WHERE id='$_GET[id]'");
header("Location: surat-keluar.php");
?>