<?php
require 'config/database.php';

// Query untuk menampilkan buku dengan stok paling sedikit (perlu pengadaan)
// Ambil buku dengan stok <= 15 dan urutkan dari stok terkecil
$query = "SELECT b.*, p.nama as nama_penerbit, p.telepon, p.alamat, p.kota
          FROM buku b
          JOIN penerbit p ON b.id_penerbit = p.id_penerbit
          WHERE b.stok <= 15
          ORDER BY b.stok ASC, b.id_buku ASC";

$result = mysqli_query($conn, $query);
$total_perlu_pesan = mysqli_num_rows($result);

// Hitung total stok yang perlu dibeli
$stok_query = "SELECT SUM(b.stok) as total_stok FROM buku b WHERE b.stok <= 15";
$stok_result = mysqli_query($conn, $stok_query);
$stok_data = mysqli_fetch_assoc($stok_result);
$total_stok_minimal = $stok_data['total_stok'] ? $stok_data['total_stok'] : 0;

// Hitung total perkiraan biaya pengadaan
$cost_query = "SELECT SUM(b.harga * b.stok) as total_cost FROM buku b WHERE b.stok <= 15";
$cost_result = mysqli_query($conn, $cost_query);
$cost_data = mysqli_fetch_assoc($cost_result);
$total_cost = $cost_data['total_cost'] ? $cost_data['total_cost'] : 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNI BOOKSTORE - Pengadaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'nav.php'; ?>

    <!-- Kop Resmi untuk Cetak -->
    <div class="print-only" style="text-align: center; margin-bottom: 20px; border-bottom: 3px solid #667eea; padding-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);">
        <h1 style="margin: 0; font-size: 28px; color: #667eea; text-shadow: 1px 1px 2px rgba(0,0,0,0.1);">UNI BOOKSTORE</h1>
        <p style="margin: 5px 0; font-weight: bold;">Jl. Sudirman No. 123, Bandung - Jawa Barat</p>
        <p style="margin: 5px 0;">Telp: (022) 1234567 | Email: info@unibookstore.com</p>
        <h2 style="margin: 20px 0 10px 0; font-size: 20px; color: #2c3e50; border-top: 2px solid #667eea; padding-top: 10px;">LAPORAN PENGADAAN BUKU</h2>
        <p style="margin: 0; font-style: italic;">Tanggal: <?php echo date('d F Y'); ?></p>
    </div>

    <!-- Main Content -->
    <main class="container">
        <h2>Laporan Pengadaan Buku</h2>

        <!-- Statistics Cards -->
        <div class="pengadaan-stats">
            <div class="stat-card danger">
                <h3>Buku Perlu Pesan</h3>
                <div class="stat-value"><?php echo $total_perlu_pesan; ?></div>
            </div>
            <div class="stat-card warning">
                <h3>Total Stok Minimal</h3>
                <div class="stat-value"><?php echo $total_stok_minimal; ?></div>
            </div>
            <div class="stat-card success">
                <h3>Est. Biaya Pengadaan</h3>
                <div class="stat-value">Rp. <?php echo number_format($total_cost, 0, ',', '.'); ?></div>
            </div>
        </div>

        <!-- Tabel Pengadaan -->
        <?php if ($total_perlu_pesan > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Buku</th>
                        <th>Nama Buku</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Penerbit</th>
                        <th>Alamat Penerbit</th>
                        <th>Telepon</th>
                        <th>Harga Satuan</th>
                        <th>Est. Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        $est_biaya = $row['harga'] * $row['stok'];
                    ?>
                        <tr>
                            <td><strong><?php echo $no++; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['id_buku']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_buku']); ?></td>
                            <td>
                                <span style="
                                    padding: 5px 10px;
                                    border-radius: 3px;
                                    font-size: 12px;
                                    font-weight: bold;
                                    <?php
                                    if ($row['kategori'] == 'Keilmuan') {
                                        echo 'background-color: #3498db; color: white;';
                                    } elseif ($row['kategori'] == 'Bisnis') {
                                        echo 'background-color: #e74c3c; color: white;';
                                    } else {
                                        echo 'background-color: #9b59b6; color: white;';
                                    }
                                    ?>
                                ">
                                    <?php echo htmlspecialchars($row['kategori']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['stok'] <= 10): ?>
                                    <span class="status-urgent">
                                        <?php echo $row['stok']; ?> ⚠️ URGENT
                                    </span>
                                <?php else: ?>
                                    <span class="status-warning">
                                        <?php echo $row['stok']; ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($row['nama_penerbit']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?>, <?php echo htmlspecialchars($row['kota']); ?></td>
                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                            <td>Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><strong>Rp. <?php echo number_format($est_biaya, 0, ',', '.'); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #ffffffff; color: black; font-weight: bold;">
                        <td colspan="9" style="text-align: right;">TOTAL ESTIMASI BIAYA PENGADAAN:</td>
                        <td>Rp. <?php echo number_format($total_cost, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Print Button -->
            <div style="margin-top: 20px; text-align: right;" class="no-print">
                <button class="btn" onclick="window.print()">🖨️ Cetak Laporan</button>
                <button class="btn" onclick="window.history.back()">← Kembali</button>
            </div>

        <?php else: ?>
            <div class="alert alert-success" style="text-align: center;">
                ✅ Semua buku dalam stok optimal (> 15 unit). Tidak ada pengadaan yang diperlukan.
            </div>
        <?php endif; ?>

    </main>

    <!-- Signature untuk Cetak -->
    <div class="print-only" style="margin-top: 50px; text-align: right; padding-right: 50px; border-top: 2px solid #667eea; padding-top: 20px;">
        <p style="margin: 0; font-weight: bold;">Bandung, <?php echo date('d F Y'); ?></p>
        <p style="margin: 10px 0; font-style: italic;">Mengetahui,</p>
        <br><br><br>
        <p style="border-top: 1px solid #000; width: 200px; margin-left: auto; font-weight: bold; text-align: center;">Admin Perpus</p>
        <p style="margin: 5px 0; font-size: 12px; color: #666;">(Nama Lengkap Admin)</p>
    </div>
</body>

</html>

<?php mysqli_close($conn); ?>
