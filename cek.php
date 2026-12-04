<?php
include 'koneksi.php';
$q = mysqli_query($koneksi, "SHOW COLUMNS FROM disposisi");
echo "<h2>Kolom di tabel disposisi:</h2><ul>";
while($r = mysqli_fetch_assoc($q)){ echo "<li><b>".$r['Field']."</b> - ".$r['Type']."</li>"; }
echo "</ul>";
$q2 = mysqli_query($koneksi, "SELECT * FROM disposisi LIMIT 1");
echo "<h2>Isi 1 data:</h2><pre>";
print_r(mysqli_fetch_assoc($q2));
echo "</pre>";
?>