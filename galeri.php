<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

/* ========== PROSES TAMBAH ========== */
if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    // Tambah data galeri
    $sql = "INSERT INTO galeri (id_kegiatan, tanggal, deskripsi) 
            VALUES ('$id_kegiatan', '$tanggal', '$deskripsi')";
    $conn->query($sql);
    header("Location: galeri.php");
    exit();
}

/* ========== PROSES EDIT ========== */
elseif ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "UPDATE galeri 
            SET id_kegiatan='$id_kegiatan', tanggal='$tanggal', deskripsi='$deskripsi' 
            WHERE id=$id";
    $conn->query($sql);
    header("Location: galeri.php");
    exit();
}

/* ========== PROSES HAPUS ========== */
elseif ($action == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM galeri WHERE id=$id";
    $conn->query($sql);
    header("Location: galeri.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Laporan - ScoutApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2><img src="uploads/logoaku.jpg" alt="ScoutApp Logo" class="logo"> ScoutApp</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="kegiatan.php">Kegiatan Pramuka</a></li>
            <li><a href="galeri.php" class="active">Laporan</a></li>
            <li><a href="logout.php">Keluar</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Kelola Laporan</h1>
            <a href="index.php" class="btn">Kembali ke Dashboard</a>
        </div>

        <?php if ($action == 'list'): ?>
            <div class="form-container">
                <a href="galeri.php?action=add" class="btn btn-success">Tambah Laporan Baru</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Materi</th>
                        <th>Pembimbing</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $result = $conn->query("SELECT galeri.*, kegiatan_pramuka.materi, kegiatan_pramuka.pembimbing 
                                            FROM galeri 
                                            LEFT JOIN kegiatan_pramuka 
                                            ON galeri.id_kegiatan = kegiatan_pramuka.id_kegiatan
                                            ORDER BY galeri.id DESC");

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['materi']}</td>
                                    <td>{$row['pembimbing']}</td>
                                    <td>{$row['tanggal']}</td>
                                    <td>{$row['deskripsi']}</td>
                                    <td>
                                        <a href='galeri.php?action=edit&id={$row['id']}' class='btn'>Edit</a>
                                        <a href='galeri.php?action=delete&id={$row['id']}' 
                                           class='btn btn-danger'
                                           onclick='return confirm(\"Apakah Anda yakin?\")'>Hapus</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Tidak ada item galeri.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($action == 'add'): ?>
            <div class="form-container">
                <h2>Tambah Laporan Baru</h2>
                <form method="post">
                    <label>Pilih Kegiatan:</label>
                    <select name="id_kegiatan" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php
                        $kegiatan = $conn->query("SELECT * FROM kegiatan_pramuka ORDER BY id_kegiatan DESC");
                        while ($k = $kegiatan->fetch_assoc()) {
                            echo "<option value='{$k['id_kegiatan']}'>{$k['materi']} - {$k['pembimbing']}</option>";
                        }
                        ?>
                    </select>

                    <label>Tanggal:</label>
                    <input type="date" name="tanggal" required>

                    <label>Deskripsi:</label>
                    <textarea name="deskripsi"></textarea>

                    <button type="submit">Tambah Laporan</button>
                    <a href="galeri.php" class="btn">Batal</a>
                </form>
            </div>

        <?php elseif ($action == 'edit'): ?>
            <?php
            $id = $_GET['id'];
            $data = $conn->query("SELECT * FROM galeri WHERE id=$id")->fetch_assoc();
            ?>
            <div class="form-container">
                <h2>Edit Laporan</h2>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <label>Pilih Kegiatan:</label>
                    <select name="id_kegiatan" required>
                        <?php
                        $kegiatan = $conn->query("SELECT * FROM kegiatan_pramuka ORDER BY id_kegiatan DESC");
                        while ($k = $kegiatan->fetch_assoc()) {
                            $selected = ($k['id_kegiatan'] == $data['id_kegiatan']) ? "selected" : "";
                            echo "<option value='{$k['id_kegiatan']}' $selected>{$k['materi']} - {$k['pembimbing']}</option>";
                        }
                        ?>
                    </select>

                    <label>Tanggal:</label>
                    <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>

                    <label>Deskripsi:</label>
                    <textarea name="deskripsi"><?= $data['deskripsi']; ?></textarea>

                    <button type="submit">Perbarui Laporan</button>
                    <a href="galeri.php" class="btn">Batal</a>
                </form>
            </div>

        <?php endif; ?>
    </div>
</div>
</body>
</html>
