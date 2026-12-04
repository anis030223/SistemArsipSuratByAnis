<?php
include 'koneksi.php';
mysqli_query($koneksi, "DELETE FROM surat_masuk WHERE id='$_GET[id]'");
header("location:surat-masuk.php");
?>