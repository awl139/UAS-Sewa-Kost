<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Kamar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Tambah Kamar</h3>

<form method="post">
<div class="mb-3">
<label>Lokasi</label>
<select name="id_lokasi" class="form-control">
<?php
$q=mysqli_query($conn,"SELECT * FROM lokasi");
while($l=mysqli_fetch_array($q)){
echo "<option value='$l[id]'>$l[nama_lokasi]</option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Keterangan</label>
<input type="text" name="keterangan" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option>Kosong</option>
<option>Dipesan</option>
<option>Terisi</option>
</select>
</div>

<button name="simpan" class="btn btn-primary">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO kamar VALUES(
NULL,'$_POST[id_lokasi]','$_POST[keterangan]','$_POST[status]'
)");
header("location:index.php");
}
?>
</div>

</body>
</html>
