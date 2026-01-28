<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">🛏️ Data Kamar</h3>
                <p class="text-muted">Daftar semua kamar kost yang tersedia</p>
            </div>
            <a href="tambah.php" class="btn btn-primary">
                + Tambah Kamar
            </a>
        </div>

        <!-- Tabel Data -->
        <div class="table-container">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Lokasi</th>
                        <th width="40%">Keterangan</th>
                        <th width="15%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query untuk mengambil data kamar dengan JOIN ke lokasi
                    // PASTIKAN ambil kolom status_aktif
                    $query = "SELECT kamar.*, lokasi.nama_lokasi 
                              FROM kamar 
                              JOIN lokasi ON kamar.id_lokasi = lokasi.id 
                              ORDER BY lokasi.nama_lokasi, kamar.id";
                    
                    $result = mysqli_query($conn, $query);
                    $no = 1;
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($d = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($d['nama_lokasi']) ?></td>
                        <td><?= htmlspecialchars($d['keterangan']) ?></td>
                        <td>
                            <?php
                            // PERBAIKAN DISINI: gunakan status_aktif bukan status
                            $status = $d['status_aktif'];
                            
                            if ($status == 'K') {
                                echo '<span class="badge bg-success">Kosong</span>';
                            } elseif ($status == 'D') {
                                echo '<span class="badge bg-warning text-dark">Dipesan</span>';
                            } elseif ($status == 'T') {
                                echo '<span class="badge bg-danger">Terisi</span>';
                            } else {
                                echo '<span class="badge bg-secondary">' . $status . '</span>';
                            }
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $d['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data kamar. <a href="tambah.php">Tambah kamar pertama</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <a href="../index.php" class="btn btn-secondary mt-3">← Kembali ke Menu Utama</a>
    </div>
</body>
</html>