<?php
require 'config/database.php';

$message = '';
$message_type = '';

// ==================== OPERASI BUKU ====================
// ADD BUKU
if (isset($_POST['add_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $nama_buku = mysqli_real_escape_string($conn, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);

    $check = mysqli_query($conn, "SELECT id_buku FROM buku WHERE id_buku = '$id_buku'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ ID Buku sudah ada!";
        $message_type = 'danger';
    } else {
        $insert = mysqli_query($conn, "INSERT INTO buku (id_buku, kategori, nama_buku, harga, stok, id_penerbit)
                                        VALUES ('$id_buku', '$kategori', '$nama_buku', $harga, $stok, '$id_penerbit')");
        if ($insert) {
            $message = "✅ Buku berhasil ditambahkan!";
            $message_type = 'success';
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
            $message_type = 'danger';
        }
    }
}

// EDIT BUKU
if (isset($_POST['edit_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $nama_buku = mysqli_real_escape_string($conn, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);

    $update = mysqli_query($conn, "UPDATE buku SET kategori='$kategori', nama_buku='$nama_buku',
                                   harga=$harga, stok=$stok, id_penerbit='$id_penerbit'
                                   WHERE id_buku='$id_buku'");
    if ($update) {
        $message = "✅ Buku berhasil diperbarui!";
        $message_type = 'success';
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
        $message_type = 'danger';
    }
}

// DELETE BUKU
if (isset($_GET['delete_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['delete_buku']);
    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id_buku'");
    if ($delete) {
        $message = "✅ Buku berhasil dihapus!";
        $message_type = 'success';
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
        $message_type = 'danger';
    }
}

// ==================== OPERASI PENERBIT ====================
// ADD PENERBIT
if (isset($_POST['add_penerbit'])) {
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $check = mysqli_query($conn, "SELECT id_penerbit FROM penerbit WHERE id_penerbit = '$id_penerbit'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ ID Penerbit sudah ada!";
        $message_type = 'danger';
    } else {
        $insert = mysqli_query($conn, "INSERT INTO penerbit (id_penerbit, nama, alamat, kota, telepon)
                                        VALUES ('$id_penerbit', '$nama', '$alamat', '$kota', '$telepon')");
        if ($insert) {
            $message = "✅ Penerbit berhasil ditambahkan!";
            $message_type = 'success';
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
            $message_type = 'danger';
        }
    }
}

// EDIT PENERBIT
if (isset($_POST['edit_penerbit'])) {
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $update = mysqli_query($conn, "UPDATE penerbit SET nama='$nama', alamat='$alamat',
                                   kota='$kota', telepon='$telepon' WHERE id_penerbit='$id_penerbit'");
    if ($update) {
        $message = "✅ Penerbit berhasil diperbarui!";
        $message_type = 'success';
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
        $message_type = 'danger';
    }
}

// DELETE PENERBIT
if (isset($_GET['delete_penerbit'])) {
    $id_penerbit = mysqli_real_escape_string($conn, $_GET['delete_penerbit']);

    // Cek apakah penerbit masih digunakan di tabel buku
    $check = mysqli_query($conn, "SELECT COUNT(*) as count FROM buku WHERE id_penerbit='$id_penerbit'");
    $row = mysqli_fetch_assoc($check);

    if ($row['count'] > 0) {
        $message = "❌ Tidak bisa menghapus! Penerbit masih digunakan oleh " . $row['count'] . " buku.";
        $message_type = 'danger';
    } else {
        $delete = mysqli_query($conn, "DELETE FROM penerbit WHERE id_penerbit='$id_penerbit'");
        if ($delete) {
            $message = "✅ Penerbit berhasil dihapus!";
            $message_type = 'success';
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
            $message_type = 'danger';
        }
    }
}

// Get data buku untuk diedit
$edit_buku = null;
if (isset($_GET['edit_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['edit_buku']);
    $result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'");
    $edit_buku = mysqli_fetch_assoc($result);
}

// Get data penerbit untuk diedit
$edit_penerbit = null;
if (isset($_GET['edit_penerbit'])) {
    $id_penerbit = mysqli_real_escape_string($conn, $_GET['edit_penerbit']);
    $result = mysqli_query($conn, "SELECT * FROM penerbit WHERE id_penerbit='$id_penerbit'");
    $edit_penerbit = mysqli_fetch_assoc($result);
}

// Query untuk menampilkan data
$buku_query = "SELECT b.*, p.nama as nama_penerbit FROM buku b JOIN penerbit p ON b.id_penerbit = p.id_penerbit ORDER BY b.id_buku DESC";
$buku_result = mysqli_query($conn, $buku_query);

$penerbit_query = "SELECT * FROM penerbit ORDER BY id_penerbit";
$penerbit_result = mysqli_query($conn, $penerbit_query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNI BOOKSTORE - Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include 'nav.php'; ?>

    <!-- Main Content -->
    <main class="container">
        <h2>Panel Administrasi</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="admin-container">

            <!-- SECTION BUKU -->
            <div class="admin-section">
                <h3>📖 Kelola Buku</h3>

                <!-- Form Add/Edit Buku -->
                <div class="form-section">
                    <h4><?php echo $edit_buku ? 'Edit Buku' : 'Tambah Buku Baru'; ?></h4>
                    <form method="POST">
                        <div class="form-group">
                            <label>ID Buku</label>
                            <input type="text" name="id_buku"
                                value="<?php echo $edit_buku ? htmlspecialchars($edit_buku['id_buku']) : ''; ?>"
                                <?php echo $edit_buku ? 'readonly' : ''; ?> required>
                        </div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" required>
                                <option value="">- Pilih Kategori -</option>
                                <option value="Keilmuan" <?php echo ($edit_buku && $edit_buku['kategori'] == 'Keilmuan') ? 'selected' : ''; ?>>Keilmuan</option>
                                <option value="Bisnis" <?php echo ($edit_buku && $edit_buku['kategori'] == 'Bisnis') ? 'selected' : ''; ?>>Bisnis</option>
                                <option value="Novel" <?php echo ($edit_buku && $edit_buku['kategori'] == 'Novel') ? 'selected' : ''; ?>>Novel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Buku</label>
                            <input type="text" name="nama_buku"
                                value="<?php echo $edit_buku ? htmlspecialchars($edit_buku['nama_buku']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga"
                                value="<?php echo $edit_buku ? $edit_buku['harga'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok"
                                value="<?php echo $edit_buku ? $edit_buku['stok'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Penerbit</label>
                            <select name="id_penerbit" required>
                                <option value="">- Pilih Penerbit -</option>
                                <?php
                                $penerbit_check = mysqli_query($conn, "SELECT * FROM penerbit");
                                while ($p = mysqli_fetch_assoc($penerbit_check)):
                                ?>
                                    <option value="<?php echo $p['id_penerbit']; ?>"
                                        <?php echo ($edit_buku && $edit_buku['id_penerbit'] == $p['id_penerbit']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($p['nama']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" name="<?php echo $edit_buku ? 'edit_buku' : 'add_buku'; ?>" class="btn btn-success">
                            <?php echo $edit_buku ? '💾 Update' : '➕ Tambah'; ?>
                        </button>
                        <?php if ($edit_buku): ?>
                            <a href="admin.php" class="btn">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Tabel Buku -->
                <div class="table-section">
                    <h4>Daftar Buku (<?php echo mysqli_num_rows($buku_result); ?>)</h4>
                    <table style="font-size: 13px;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Buku</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($buku_result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id_buku']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['nama_buku'], 0, 30)); ?></td>
                                    <td>Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td><?php echo $row['stok']; ?></td>
                                    <td class="action-buttons">
                                        <a href="admin.php?edit_buku=<?php echo $row['id_buku']; ?>" class="btn-edit">Edit</a>
                                        <a href="admin.php?delete_buku=<?php echo $row['id_buku']; ?>" class="btn-delete"
                                            onclick="return confirmDelete('<?php echo htmlspecialchars($row['nama_buku']); ?>')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- SECTION PENERBIT -->
            <div class="admin-section">
                <h3>🏢 Kelola Penerbit</h3>

                <!-- Form Add/Edit Penerbit -->
                <div class="form-section">
                    <h4><?php echo $edit_penerbit ? 'Edit Penerbit' : 'Tambah Penerbit Baru'; ?></h4>
                    <form method="POST">
                        <div class="form-group">
                            <label>ID Penerbit</label>
                            <input type="text" name="id_penerbit"
                                value="<?php echo $edit_penerbit ? htmlspecialchars($edit_penerbit['id_penerbit']) : ''; ?>"
                                <?php echo $edit_penerbit ? 'readonly' : ''; ?> required>
                        </div>
                        <div class="form-group">
                            <label>Nama Penerbit</label>
                            <input type="text" name="nama"
                                value="<?php echo $edit_penerbit ? htmlspecialchars($edit_penerbit['nama']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" required><?php echo $edit_penerbit ? htmlspecialchars($edit_penerbit['alamat']) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Kota</label>
                            <input type="text" name="kota"
                                value="<?php echo $edit_penerbit ? htmlspecialchars($edit_penerbit['kota']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="telepon"
                                value="<?php echo $edit_penerbit ? htmlspecialchars($edit_penerbit['telepon']) : ''; ?>" required>
                        </div>
                        <button type="submit" name="<?php echo $edit_penerbit ? 'edit_penerbit' : 'add_penerbit'; ?>" class="btn btn-success">
                            <?php echo $edit_penerbit ? '💾 Update' : '➕ Tambah'; ?>
                        </button>
                        <?php if ($edit_penerbit): ?>
                            <a href="admin.php" class="btn">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Tabel Penerbit -->
                <div class="table-section">
                    <h4>Daftar Penerbit (<?php echo mysqli_num_rows($penerbit_result); ?>)</h4>
                    <table style="font-size: 13px;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Kota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $penerbit_result = mysqli_query($conn, $penerbit_query);
                            while ($row = mysqli_fetch_assoc($penerbit_result)):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id_penerbit']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['kota']); ?></td>
                                    <td class="action-buttons">
                                        <a href="admin.php?edit_penerbit=<?php echo $row['id_penerbit']; ?>" class="btn-edit">Edit</a>
                                        <a href="admin.php?delete_penerbit=<?php echo $row['id_penerbit']; ?>" class="btn-delete"
                                            onclick="return confirmDelete('<?php echo htmlspecialchars($row['nama']); ?>')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </main>
</body>

</html>

<?php mysqli_close($conn); ?>
