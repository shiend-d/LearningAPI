<?php
// index.php - Dashboard Admin
require_once 'connection.php';

// Hitung statistik
$stmt = $pdo->query("SELECT 
    SUM(CASE WHEN jenis='Pemasukan' THEN nominal ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis='Pengeluaran' THEN nominal ELSE 0 END) as total_keluar,
    COUNT(*) as total_transaksi
FROM transaksi");
$stat_transaksi = $stmt->fetch();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM produk");
$stat_produk = $stmt->fetch();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bahan_baku");
$stat_bahan = $stmt->fetch();

$profit = $stat_transaksi['total_masuk'] - $stat_transaksi['total_keluar'];

$page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dasasena Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-section">
                <div class="logo">D</div>
                <div class="brand-name">Dasasena</div>
            </div>
            <nav class="nav-menu">
                <a href="index.php" class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="transaksi/" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Keuangan</span>
                </a>
                <a href="produk/" class="nav-item">
                    <i class="fas fa-box"></i>
                    <span>Produk</span>
                </a>
                <a href="bahan/" class="nav-item">
                    <i class="fas fa-warehouse"></i>
                    <span>Stok & Bahan Baku</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="breadcrumb">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </div>
                <div class="user-info">
                    <span>Admin</span>
                    <div class="user-avatar">A</div>
                </div>
            </div>

            <h1 class="page-title">Selamat Datang Admin X</h1>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-value"><?= formatRupiah($stat_transaksi['total_masuk']) ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-value"><?= formatRupiah($stat_transaksi['total_keluar']) ?></div>
                    <div class="stat-label">Total Pengeluaran</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="stat-value"><?= formatRupiah($profit) ?></div>
                    <div class="stat-label">Profit Bersih</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-value"><?= $stat_produk['total'] ?></div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Transaksi Terbaru</h3>
                    <a href="transaksi/" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 5");
                            while ($row = $stmt->fetch()):
                            ?>
                            <tr>
                                <td>#<?= $row['id'] ?></td>
                                <td><?= formatTanggal($row['tanggal']) ?></td>
                                <td>
                                    <span class="badge <?= $row['jenis'] == 'Pemasukan' ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $row['jenis'] ?>
                                    </span>
                                </td>
                                <td><?= formatRupiah($row['nominal']) ?></td>
                                <td><?= $row['kategori'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>