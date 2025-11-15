<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $materi = $_POST['materi'];
    $pembimbing = $_POST['pembimbing'];
    $sql = "INSERT INTO kegiatan_pramuka (tanggal, materi, pembimbing) VALUES ('$tanggal', '$materi', '$pembimbing')";
    $conn->query($sql);
    header("Location: kegiatan.php");
} elseif ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $materi = $_POST['materi'];
    $pembimbing = $_POST['pembimbing'];
    $sql = "UPDATE kegiatan_pramuka SET tanggal='$tanggal', materi='$materi', pembimbing='$pembimbing' WHERE id_kegiatan=$id";
    $conn->query($sql);
    header("Location: kegiatan.php");
} elseif ($action == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM kegiatan_pramuka WHERE id_kegiatan=$id";
    $conn->query($sql);
    header("Location: kegiatan.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Kegiatan Pramuka - ScoutApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2><img src="uploads/logoaku.jpg" alt="ScoutApp Logo" class="logo"> ScoutApp</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kegiatan.php" class="active">Kegiatan Pramuka</a></li>
                <li><a href="galeri.php">Laporan</a></li>
                <li><a href="logout.php">Keluar</a></li>
            </ul>
        </div>



        <div class="main-content">
            <div class="header">
                <h1>Kelola Kegiatan Pramuka</h1>
                <a href="index.php" class="btn">Kembali ke Dashboard</a>
            </div>
            <?php if ($action == 'list'): ?>
                <div class="form-container">
                    <a href="kegiatan.php?action=add" class="btn btn-success">Tambah Kegiatan Baru</a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Materi</th>
                                <th>Pembimbing</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM kegiatan_pramuka");
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <td>{$row['id_kegiatan']}</td>
                                            <td>{$row['tanggal']}</td>
                                            <td>{$row['materi']}</td>
                                            <td>{$row['pembimbing']}</td>
                                            <td>
                                                <a href='kegiatan.php?action=edit&id={$row['id_kegiatan']}' class='btn'>Edit</a>
                                                <a href='kegiatan.php?action=delete&id={$row['id_kegiatan']}' class='btn btn-danger' onclick='return confirm(\"Apakah Anda yakin?\")'>Hapus</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>Tidak ada kegiatan ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($action == 'add'): ?>
                <div class="form-container">
                    <h2>Tambah Kegiatan Pramuka Baru</h2>
                    <form method="post">
                        <label>Tanggal:</label>
                        <input type="date" name="tanggal" required>
                        <label>Materi:</label>
                        <input type="text" name="materi" required>
                        <label>Pembimbing:</label>
                        <input type="text" name="pembimbing" required>
                        <button type="submit">Tambah Kegiatan</button>
                        <a href="kegiatan.php" class="btn">Batal</a>
                    </form>
                </div>
            <?php elseif ($action == 'edit'): ?>
                <?php
                $id = $_GET['id'];
                $result = $conn->query("SELECT * FROM kegiatan_pramuka WHERE id_kegiatan=$id");
                $row = $result->fetch_assoc();
                ?>
                <div class="form-container">
                    <h2>Edit Kegiatan Pramuka</h2>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $row['id_kegiatan']; ?>">
                        <label>Tanggal:</label>
                        <input type="date" name="tanggal" value="<?php echo $row['tanggal']; ?>" required>
                        <label>Materi:</label>
                        <input type="text" name="materi" value="<?php echo $row['materi']; ?>" required>
                        <label>Pembimbing:</label>
                        <input type="text" name="pembimbing" value="<?php echo $row['pembimbing']; ?>" required>
                        <button type="submit">Perbarui Kegiatan</button>
                        <a href="kegiatan.php" class="btn">Batal</a>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
