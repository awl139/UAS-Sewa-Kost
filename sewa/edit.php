<?php
include "../config/koneksi.php";
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM sewa WHERE id='$id'"));
?>

<form method="post">
    Tanggal Masuk:
    <input type="date" name="tgl_masuk" value="<?= $d['tgl_masuk'] ?>"><br><br>

    Tanggal Selesai:
    <input type="date" name="tgl_selesai" value="<?= $d['tgl_selesai'] ?>"><br><br>

    <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE sewa SET
        tgl_masuk='$_POST[tgl_masuk]',
        tgl_selesai='$_POST[tgl_selesai]'
        WHERE id='$id'
    ");
    header("location:index.php");
}
?>
