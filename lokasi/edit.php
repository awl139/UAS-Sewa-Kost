<?php
include "../config/koneksi.php";
$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM lokasi WHERE id='$_GET[id]'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Lokasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Edit Lokasi</h3>

<form method="post">
    <div class="mb-3">
        <label>Nama Lokasi</label>
        <input type="text" name="nama_lokasi" value="<?= $data['nama_lokasi'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea>
    </div>

    <button name="update" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn,"UPDATE lokasi SET 
        nama_lokasi='$_POST[nama_lokasi]',
        alamat='$_POST[alamat]'
        WHERE id='$_GET[id]' ");
    header("location:index.php");
}
?>
</div>

</body>
</html>
