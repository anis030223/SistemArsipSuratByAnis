<?php include 'koneksi.php'; ?>
<h2>Data Users</h2>
<table border="1" cellpadding="10">
<tr><th>ID</th><th>Nama</th><th>Username</th><th>Level</th></tr>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM users");
while($row = mysqli_fetch_assoc($data)){
  echo "<tr><td>".$row['id']."</td><td>".$row['nama']."</td><td>".$row['username']."</td><td>".$row['level']."</td></tr>";
}
?>
</table>