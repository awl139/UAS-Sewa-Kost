<?php
include "../config/koneksi.php";
mysqli_query($conn,"DELETE FROM sewa WHERE id='$_GET[id]'");
header("location:index.php");
?>
