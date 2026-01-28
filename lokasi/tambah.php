<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Lokasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Tambah Lokasi</h3>

<form method="post">
    <div class="mb-3">
        <label>Nama Lokasi</label>
        <input type="text" name="nama_lokasi" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <button name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO lokasi VALUES(NULL,'$_POST[nama_lokasi]','$_POST[alamat]')");
    header("location:index.php");
}
?>
</div>

</body>
</html>
