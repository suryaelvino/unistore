<?php
require 'config/database.php';

// Variabel untuk search
$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Query untuk menampilkan buku dengan JOIN penerbit
if ($search) {
    $query = "SELECT b.*, p.nama as nama_penerbit
              FROM buku b
              JOIN penerbit p ON b.id_penerbit = p.id_penerbit
              WHERE b.nama_buku LIKE '%$search%'
              ORDER BY b.id_buku DESC";
} else {
    $query = "SELECT b.*, p.nama as nama_penerbit
              FROM buku b
              JOIN penerbit p ON b.id_penerbit = p.id_penerbit
              ORDER BY b.id_buku DESC";
}

$result = mysqli_query($conn, $query);
$total_buku = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNI BOOKSTORE - Beranda</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'nav.php'; ?>

    <!-- Main Content -->
    <main class="container">
        <h2>Daftar Buku</h2>

        <!-- Search Form -->
        <form class="search-form" method="GET">
            <input type="text" name="search" placeholder="Cari berdasarkan Nama Buku..."
                value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Cari</button>
            <?php if ($search): ?>
                <a href="index.php" class="btn" style="text-decoration: none;">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($search): ?>
            <p>Hasil pencarian untuk: <strong><?php echo htmlspecialchars($search); ?></strong>
                - Total: <?php echo $total_buku; ?> buku</p>
        <?php else: ?>
            <p>Total Buku: <strong><?php echo $total_buku; ?></strong></p>
        <?php endif; ?>

        <!-- Tabel Buku -->
        <?php if ($total_buku > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Buku</th>
                        <th>Kategori</th>
                        <th>Nama Buku</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Penerbit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['id_buku']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($row['kategori']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_buku']); ?></td>
                            <td>Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php echo $row['stok']; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_penerbit']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">
                ❌ Tidak ada data buku yang ditemukan.
            </div>
        <?php endif; ?>

    </main>
</body>

</html>

<?php mysqli_close($conn); ?>
