<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Sewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3 class="mb-3">📝 Transaksi Sewa</h3>
        
        <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Sewa</a>
        
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Lokasi</th>
                    <th>Kamar</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // QUERY YANG BENAR
                $query = "SELECT 
                            s.id,
                            p.nama AS nama_pelanggan,
                            l.nama_lokasi,
                            k.keterangan AS kamar,
                            s.tanggal_masuk,
                            s.tanggal_selesai,
                            s.status
                          FROM sewa s
                          JOIN pelanggan p ON s.id_pelanggan = p.id
                          JOIN kamar k ON s.id_kamar = k.id
                          JOIN lokasi l ON k.id_lokasi = l.id
                          ORDER BY s.tanggal_masuk DESC";
                
                $result = mysqli_query($conn, $query);
                $no = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($s = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($s['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($s['nama_lokasi']) ?></td>
                    <td><?= htmlspecialchars($s['kamar']) ?></td>
                    <td><?= date('d/m/Y', strtotime($s['tanggal_masuk'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($s['tanggal_selesai'])) ?></td>
                    <td>
                        <?php
                        if ($s['status'] == 'Terisi') {
                            echo '<span class="badge bg-success">Terisi</span>';
                        } elseif ($s['status'] == 'Dipesan') {
                            echo '<span class="badge bg-warning text-dark">Dipesan</span>';
                        } else {
                            echo '<span class="badge bg-secondary">' . $s['status'] . '</span>';
                        }
                        ?>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada transaksi sewa.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        
        <a href="../index.php" class="btn btn-secondary">← Kembali</a>
    </div>
</body>
</html>