
<?php $active = 'surat-masuk'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Surat Masuk | ARSIPKU</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
*{box-sizing:border-box}
body{margin:0;overflow-x:hidden}
.sidebar{width:260px!important;flex-shrink:0}
.main-content{margin-left:260px!important;width:calc(100% - 260px)!important;padding:22px 24px!important}
.form-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;max-width:650px}
.form-group{margin-bottom:14px}
.form-group label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
.form-group input,.form-group textarea{width:100%;padding:11px 12px;border:1px solid #e7ebf2;border-radius:9px;font:inherit;font-size:14px;outline:none;box-sizing:border-box}
.btn-row{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}
.btn-batal{padding:11px 18px;border:1px solid #ddd;background:#fff;border-radius:9px;cursor:pointer;text-decoration:none;color:#333}
.btn-simpan{padding:11px 18px;border:0;background:#1E3A8A;color:#fff;border-radius:9px;cursor:pointer;font-weight:600}
@media(max-width:900px){
.main-content{margin-left:0!important;width:100%!important}
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="main-content">

<div>
<p style="color:#64748b;font-size:12px;letter-spacing:1px">MANAJEMEN DOKUMEN</p>
<h1>Tambah Surat Masuk</h1>
<p style="color:#64748b">Isi data surat masuk di bawah ini. Data akan tersimpan di database.</p>
</div>

<div class="form-card">

<form action="proses_tambah_surat_masuk.php" method="POST">

<div class="form-group">
<label>Nomor Surat</label>
<input type="text" name="nomor_surat" required>
</div>

<div class="form-group">
<label>Tanggal</label>
<input type="date" name="tanggal_surat" required>
</div>

<div class="form-group">
<label>Asal Surat</label>
<input type="text" name="asal_surat" required>
</div>

<div class="form-group">
<label>Perihal</label>
<input type="text" name="perihal" required>
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="keterangan" rows="3"></textarea>
</div>

<div class="btn-row">
<a href="surat-masuk.php" class="btn-batal">Batal</a>
<button type="submit" class="btn-simpan">Simpan</button>
</div>

</form>
</div>
</main>

</body>
</html>
