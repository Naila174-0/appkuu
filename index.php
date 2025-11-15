<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ScoutApp</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <?php if (isset($_SESSION['username'])): ?>
        <div class="sidebar">
            <h2><img src="uploads/logoaku.jpg" alt="ScoutApp Logo" class="logo"> ScoutApp</h2>
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="kegiatan.php">Kegiatan Pramuka</a></li>
                <li><a href="galeri.php">Laporan</a></li>
               <?php if ($_SESSION['role'] == 'guru'): ?>
                <li><a href="absensi.php">Absensi Siswa</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Keluar</a></li>
            </ul>
        </div>
        <?php endif; ?>
        <div class="main-content <?php echo isset($_SESSION['username']) ? '' : 'logged-out'; ?>">
            <?php if (isset($_SESSION['username'])): ?>
            <div class="header">
                <h1>Selamat Datang di ScoutApp</h1>
                <p>Halo, <?php echo $_SESSION['username']; ?>!</p>
                <p>Kelola kegiatan pramuka Anda dengan lebih cepat dan teratur. Mulai sekarang!</p>
            </div>

            <!-- Statistics Section -->
            <div class="stats-container">
                <h2>Statistik Dashboard</h2>
                <?php
                $kegiatan_count = $conn->query("SELECT COUNT(*) as count FROM kegiatan_pramuka")->fetch_assoc()['count'];
                $galeri_count = $conn->query("SELECT COUNT(*) as count FROM galeri")->fetch_assoc()['count'];
                $user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

                // Calculate averages
                $result = $conn->query("SELECT MIN(tanggal) as min_date FROM kegiatan_pramuka");
                $min_date = $result->fetch_assoc()['min_date'];
                $avg_per_week = 0;
                $avg_per_month = 0;
                if ($kegiatan_count > 0) {
                    if ($min_date) {
                        $start = new DateTime($min_date);
                        $now = new DateTime();
                        $interval = $start->diff($now);
                        $weeks = max(1, floor($interval->days / 7));
                        $months = max(1, ($interval->y * 12) + $interval->m + ($interval->d > 0 ? 1 : 0));
                        $avg_per_week = $kegiatan_count / $weeks;
                        $avg_per_month = $kegiatan_count / $months;
                    } else {
                        // If no date, assume 1 week and 1 month
                        $avg_per_week = $kegiatan_count / 1;
                        $avg_per_month = $kegiatan_count / 1;
                    }
                }

                // Data for chart
                $chart_result = $conn->query("SELECT DATE_FORMAT(tanggal, '%Y-%m') as month, COUNT(*) as count FROM kegiatan_pramuka GROUP BY month ORDER BY month");
                $labels = [];
                $data = [];
                while ($row = $chart_result->fetch_assoc()) {
                    $labels[] = $row['month'];
                    $data[] = $row['count'];
                }
                ?>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Kegiatan Pramuka</td>
                            <td><?php echo $kegiatan_count; ?></td>
                        </tr>
                        <tr>
                            <td>Total Laporan</td>
                            <td><?php echo $galeri_count; ?></td>
                        </tr>
                        <tr>
                            <td>Total Users</td>
                            <td><?php echo $user_count; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Charts Section -->
            <div class="form-container">
                <h2>Grafik Perkembangan Kegiatan</h2>
                <div class="chart-container">
                    <canvas id="activityChart" width="400" height="200"></canvas>
                </div>
            </div>

            <div class="form-container">
                <h2>Aksi Cepat</h2>
                <p>Gunakan sidebar untuk menavigasi ke bagian aplikasi yang berbeda.</p>
                <a href="kegiatan.php" class="btn btn-success">Kelola Kegiatan Pramuka</a>
                <a href="galeri.php" class="btn btn-success">Kelola Laporan</a>
            </div>

            <!-- ScoutApp Explanation -->
            <div class="form-container">
                <h2>Tentang ScoutApp</h2>
                <p><strong>ScoutApp</strong> adalah aplikasi manajemen kegiatan Pramuka yang dirancang untuk membantu pengelolaan kegiatan kepanduan. Aplikasi ini menyediakan fitur-fitur berikut:</p>
                <ul>
                    <li><strong>Manajemen Kegiatan Pramuka:</strong> Tambah, edit, dan hapus kegiatan dengan detail tanggal, materi, dan pembimbing.</li>
                    <li><strong>Sistem Autentikasi:</strong> Login dengan keamanan MD5 untuk password.</li>
                    <li><strong>Kalkulator Matematika:</strong> Hitung relasi matematika sederhana untuk keperluan perhitungan dalam kegiatan.</li>
                </ul>
                <p>Aplikasi ini dibangun menggunakan PHP dan MySQL, dengan interface yang user-friendly dan responsif. Cocok digunakan oleh pembina Pramuka untuk mengorganisir kegiatan dan dokumentasi.</p><br></br>
                <p>Siap meningkatkan manajemen pramukamu? <br>
                    Mulai gunakan ScoutApp sekarang dan rasakan kemudahannya.</p></br>
            </div>
            <?php else: ?>
                <!-- Landing Page Content -->
                <div class="landing-nav">
                    <a href="login.php" class="btn">Daftar</a>
                    <a href="login.php" class="btn">Masuk</a>
                </div>

                <div class="hero-section">
                    <img src="uploads/logoaku.jpg" alt="ScoutApp Logo" class="hero-logo">
                    <h1>Selamat Datang di ScoutApp</h1>
                    <p class="hero-subtitle">Aplikasi Manajemen Kegiatan Pramuka Terdepan</p>
                    <p>Aplikasi inovatif untuk pengelolaan kegiatan Pramuka yang mudah, cepat, dan terorganisir dengan baik. Mulai perjalanan kepanduan Anda hari ini!</p>
                    <a href="login.php" class="btn btn-primary">Mulai Petualangan Anda</a>
                    <a href="#features" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
                </div>


                <!-- Features Section -->
                <div id="features" class="form-container">
                    <h2>Fitur Utama</h2>
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">📋</div>
                            <h3>Manajemen Kegiatan</h3>
                            <p>Tambah, edit, dan hapus kegiatan dengan detail lengkap tanggal, materi, dan pembimbing.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">🔐</div>
                            <h3>Sistem Autentikasi</h3>
                            <p>Login dengan keamanan MD5 untuk password yang aman.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">📊</div>
                            <h3>Statistik Dashboard</h3>
                            <p>Lihat perkembangan kegiatan melalui grafik dan tabel statistik interaktif.</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">✅</div>
                            <h3>Absensi Siswa</h3>
                            <p>Fitur khusus untuk guru mengelola absensi siswa pramuka dengan mudah.</p>
                        </div>
                    </div>
                </div>

                <!-- How It Works Section -->
                <div class="form-container">
                    <h2>Cara Kerja ScoutApp</h2>
                    <div class="steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h3>Daftar Akun</h3>
                                <p>Buat akun Anda dan masuk ke dashboard ScoutApp.</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h3>Kelola Kegiatan</h3>
                                <p>Tambah dan atur kegiatan Pramuka dengan detail lengkap.</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h3>Monitor Statistik</h3>
                                <p>Lihat perkembangan dan capai tujuan organisasi Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ScoutApp Explanation -->
                <div class="form-container">
                    <h2>Tentang ScoutApp</h2>
                    <p><strong>ScoutApp</strong> adalah aplikasi manajemen kegiatan Pramuka yang dirancang untuk membantu pengelolaan kegiatan kepanduan. Aplikasi ini menyediakan fitur-fitur lengkap untuk pembina Pramuka dalam mengorganisir kegiatan dan dokumentasi.</p>
                    <p>Aplikasi ini dibangun menggunakan PHP dan MySQL, dengan interface yang user-friendly dan responsif.</p><br>
                    <p>Siap meningkatkan manajemen pramukamu? <br>
                        Daftar sekarang dan rasakan kemudahannya dengan ScoutApp!</p>
                    <a href="login.php" class="btn btn-success">Daftar Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        var ctx = document.getElementById('activityChart').getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(139, 69, 19, 0.8)');
        gradient.addColorStop(1, 'rgba(250, 240, 230, 0.8)');

        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Jumlah Kegiatan',
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: gradient,
                    borderColor: 'rgba(139, 69, 19, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    hoverBackgroundColor: 'rgba(139, 69, 19, 1)',
                    hoverBorderColor: 'rgba(250, 240, 230, 1)',
                    hoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 14,
                                family: 'Roboto'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeInOutQuart'
                }
            }
        });
    </script>
</body>
</html>
