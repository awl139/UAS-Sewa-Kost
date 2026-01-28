<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3 class="mb-3">👤 Data Pelanggan</h3>

    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Pelanggan</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Telp</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM pelanggan");
        while ($d = mysqli_fetch_array($data)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['telp'] ?></td>
                <td><?= $d['alamat'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $d['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus data?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>

        </tbody>
    </table>

    <a href="../index.php" class="btn btn-secondary mt-3">⬅ Kembali</a>

</div>

</body>
</html>