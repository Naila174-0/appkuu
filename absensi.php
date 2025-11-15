<?php
session_start();
include 'db.php';

$message = "";

// Pastikan guru yang login
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'guru') {
    header("Location: index.php");
    exit();
}

// --- HAPUS ABSENSI ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['kegiatan'])) {
    $id_kegiatan = $_GET['kegiatan'];
    $conn->query("DELETE FROM absensi WHERE id_kegiatan = '$id_kegiatan'");
    $message = "Absensi berhasil dihapus!";
    header("Location: absensi.php");
    exit();
}

// --- AMBIL ID KEGIATAN ---
$selected_kegiatan = isset($_GET['kegiatan']) ? $_GET['kegiatan'] : null;

// --- PROSES SIMPAN ABSENSI ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_kegiatan'])) {

    $id_kegiatan = $_POST['id_kegiatan'];

    // Hapus absensi lama (biar tidak double)
    $conn->query("DELETE FROM absensi WHERE id_kegiatan = '$id_kegiatan'");

    // Tambahkan absensi baru
    if (isset($_POST['siswa']) && is_array($_POST['siswa'])) {
        foreach ($_POST['siswa'] as $id_siswa => $status) {

            $sqlInsert = "INSERT INTO absensi (id_kegiatan, id_siswa, status)
                          VALUES ('$id_kegiatan', '$id_siswa', '$status')";
            $conn->query($sqlInsert);
        }

        $message = "Absensi berhasil disimpan!";
    }

    // Reload data absensi setelah disimpan
    $selected_kegiatan = $id_kegiatan;

    $absensi_result = $conn->query("SELECT id_siswa, status, tanggal_input 
                                    FROM absensi 
                                    WHERE id_kegiatan = $selected_kegiatan");

    $absensi_data = [];
    $tanggal_absensi = [];

    while ($row = $absensi_result->fetch_assoc()) {
        $absensi_data[$row['id_siswa']] = $row['status'];
        $tanggal_absensi[$row['id_siswa']] = $row['tanggal_input'];
    }
}

// Jika kegiatan dipilih, load data absensi
$absensi_data = [];
$tanggal_absensi = [];

if ($selected_kegiatan) {

    // Ambil absensi existing (kalau ada)
    $absensi_result = $conn->query("SELECT id_siswa, status, tanggal_input 
                                    FROM absensi 
                                    WHERE id_kegiatan = $selected_kegiatan");

    while ($row = $absensi_result->fetch_assoc()) {
        $absensi_data[$row['id_siswa']] = $row['status'];
        $tanggal_absensi[$row['id_siswa']] = $row['tanggal_input'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Absensi Siswa - ScoutApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2><img src="uploads/logoaku.jpg" class="logo"> ScoutApp</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="kegiatan.php">Kegiatan Pramuka</a></li>
                <li><a href="galeri.php">Laporan</a></li>
                <li><a href="absensi.php" class="active">Absensi Siswa</a></li>
                <li><a href="logout.php">Keluar</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Absensi Siswa</h1>
                <p>Kelola absensi kegiatan pramuka.</p>
            </div>

            <?php if ($message): ?>
                <div class="form-container">
                    <div class="alert alert-success"><?= $message ?></div>
                </div>
            <?php endif; ?>

            <?php if (!$selected_kegiatan): ?>

            <!-- DAFTAR KEGIATAN -->
            <div class="form-container">
                <h2>Daftar Kegiatan</h2>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Materi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $kegiatan_result = $conn->query("SELECT * FROM kegiatan_pramuka ORDER BY tanggal DESC");
                        while ($keg = $kegiatan_result->fetch_assoc()):
                            $id_keg = $keg['id_kegiatan'];

                            $cek = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE id_kegiatan = $id_keg")->fetch_assoc();
                            $status = ($cek['c'] > 0) ? "Sudah Diisi" : "Belum";

                            $hadir = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE id_kegiatan=$id_keg AND status='hadir'")->fetch_assoc()['c'];
                            $absen = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE id_kegiatan=$id_keg AND status='absen'")->fetch_assoc()['c'];
                            $izin  = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE id_kegiatan=$id_keg AND status='izin'")->fetch_assoc()['c'];
                            $alpa  = $conn->query("SELECT COUNT(*) as c FROM absensi WHERE id_kegiatan=$id_keg AND status='alpa'")->fetch_assoc()['c'];

                            $hasil = ($cek['c'] > 0) ? "Hadir: $hadir | Sakit: $absen | Izin: $izin | Alpa: $alpa" : "-";
                        ?>

                        <tr>
                            <td><?= $keg['materi'] ?></td>
                            <td><?= $keg['tanggal'] ?></td>
                            <td><?= $status ?></td>
                            <td><?= $hasil ?></td>
                            <td>
                                <a href="absensi.php?kegiatan=<?= $id_keg ?>">Isi / Edit</a>
                                <?php if ($cek['c'] > 0): ?>
                                    | <a href="absensi.php?kegiatan=<?= $id_keg ?>&action=delete" onclick="return confirm('Hapus absensi?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php endwhile; ?>

                    </tbody>
                </table>
            </div>

            <?php else: ?>

            <!-- FORM ABSENSI -->
            <div class="form-container">
                <h2>Absensi Kegiatan</h2>

                <form method="post">
                    <input type="hidden" name="id_kegiatan" value="<?= $selected_kegiatan ?>">

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $siswa = $conn->query("SELECT id, username FROM users WHERE role='siswa'");
                            while ($s = $siswa->fetch_assoc()):
                            ?>

                            <tr>
                                <td><?= $s['username'] ?></td>
                                <td>
                                    <label><input type="radio" name="siswa[<?= $s['id'] ?>]" value="hadir" <?= (isset($absensi_data[$s['id']]) && $absensi_data[$s['id']] == 'hadir') ? 'checked' : '' ?> required> Hadir</label>
                                    <label><input type="radio" name="siswa[<?= $s['id'] ?>]" value="absen" <?= (isset($absensi_data[$s['id']]) && $absensi_data[$s['id']] == 'absen') ? 'checked' : '' ?>> Sakit</label>
                                    <label><input type="radio" name="siswa[<?= $s['id'] ?>]" value="izin" <?= (isset($absensi_data[$s['id']]) && $absensi_data[$s['id']] == 'izin') ? 'checked' : '' ?>> Izin</label>
                                    <label><input type="radio" name="siswa[<?= $s['id'] ?>]" value="alpa" <?= (isset($absensi_data[$s['id']]) && $absensi_data[$s['id']] == 'alpa') ? 'checked' : '' ?>> Alpa</label>
                                </td>
                            </tr>

                            <?php endwhile; ?>

                        </tbody>
                    </table>

                    <button type="submit">Simpan</button>
                </form>

                <?php if (!empty($absensi_data)): ?>

                <h3>Summary</h3>
                <?php
                $hadir = $absen = $izin = $alpa = 0;

                foreach ($absensi_data as $status) {
                    if ($status === 'hadir') $hadir++;
                    if ($status === 'absen') $absen++;
                    if ($status === 'izin')  $izin++;
                    if ($status === 'alpa')  $alpa++;
                }

                $total = count($absensi_data);
                ?>

                <p>Total: <?= $total ?> | Hadir: <?= $hadir ?> | Sakit: <?= $absen ?> | Izin: <?= $izin ?> | Alpa: <?= $alpa ?></p>

                <h3>Riwayat Absensi</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $siswa->data_seek(0);
                        while ($s = $siswa->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $s['username'] ?></td>
                            <td><?= isset($absensi_data[$s['id']]) ? ucfirst($absensi_data[$s['id']]) : '-' ?></td>
                            <td><?= isset($tanggal_absensi[$s['id']]) ? $tanggal_absensi[$s['id']] : '-' ?></td>
                        </tr>
                        <?php endwhile; ?>

                    </tbody>
                </table>

                <?php endif; ?>

                <a href="absensi.php">Kembali</a>
            </div>

            <?php endif; ?>

        </div>
    </div>
</body>
</html>
