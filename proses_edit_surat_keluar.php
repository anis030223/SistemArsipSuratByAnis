<?php
include 'koneksi.php';
mysqli_query($koneksi, "UPDATE surat_keluar SET nomor_surat='$_POST[nomor_surat]', tanggal_surat='$_POST[tanggal_surat]', tujuan='$_POST[tujuan]', perihal='$_POST[perihal]', keterangan='$_POST[keterangan]' WHERE id='$_POST[id]'");
header("Location: surat-keluar.php");
?>