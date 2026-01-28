<?php
include "../config/koneksi.php";
$id=$_GET['id'];
$d=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM kamar WHERE id=$id"));
?>

<form method="post">
    Keterangan:
    <input type="text" name="ket" value="<?= $d['keterangan'] ?>"><br>
    Status:
    <input type="text" name="status" value="<?= $d['status_aktif'] ?>"><br>
    <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE kamar SET
    keterangan='$_POST[ket]',
    status_aktif='$_POST[status]'
    WHERE id=$id");
    header("location:index.php");
}
?>
