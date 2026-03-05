<?php
// transaksi/index.php
require_once '../connection.php';

// Konfigurasi Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter dan Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$filter_sort = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// Build Query
$where = [];
$params = [];

if ($search) {
    $where[] = "(detail LIKE ? OR kategori LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_jenis) {
    $where[] = "jenis = ?";
    $params[] = $filter_jenis;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Sorting
$orderBy = "ORDER BY ";
switch($filter_sort) {
    case 'terlama':
        $orderBy .= "tanggal ASC";
        break;
    case 'termahal':
        $orderBy .= "nominal DESC";
        break;
    case 'termurah':
        $orderBy .= "nominal ASC";
        break;
    case 'terbaru':
    default:
        $orderBy .= "tanggal DESC";
        break;
}

// Hitung total data
$countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM transaksi $whereClause");
$countStmt->execute($params);
$totalData = $countStmt->fetch()['total'];
$totalPages = ceil($totalData / $limit);

// Ambil data
$sql = "SELECT * FROM transaksi $whereClause $orderBy LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);

$paramIndex = 1;
foreach ($params as $param) {
    $stmt->bindValue($paramIndex++, $param);
}
$stmt->bindValue($paramIndex++, $limit, PDO::PARAM_INT);
$stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
$stmt->execute();
$transaksi = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - Dasasena Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="logo-section">
                <div class="logo">D</div>
                <div class="brand-name">Dasasena</div>
            </div>
            <nav class="nav-menu">
                <a href="../index.php" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="./" class="nav-item active">
                    <i class="fas fa-chart-line"></i>
                    <span>Keuangan</span>
                </a>
                <a href="../produk/" class="nav-item">
                    <i class="fas fa-box"></i>
                    <span>Produk</span>
                </a>
                <a href="../bahan/" class="nav-item">
                    <i class="fas fa-warehouse"></i>
                    <span>Stok & Bahan Baku</span>
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="header">
                <div class="breadcrumb">
                    <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
                    <span>/</span>
                    <span>Keuangan</span>
                </div>
                <div class="user-info">
                    <span>Admin</span>
                    <div class="user-avatar">A</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Kelola Transaksi dan Keuangan</h2>
                    <a href="tambah.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Transaksi
                    </a>
                </div>

                <div class="toolbar">
                    <form method="GET" class="search-box">
                        <input type="text" name="search" placeholder="Cari transaksi..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    
                    <form method="GET" class="filter-group">
                        <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                        <?php endif; ?>
                        
                        <select name="jenis" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Jenis</option>
                            <option value="Pemasukan" <?= $filter_jenis == 'Pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?= $filter_jenis == 'Pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                        </select>
                        
                        <select name="sort" class="filter-select" onchange="this.form.submit()">
                            <option value="terbaru" <?= $filter_sort == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="terlama" <?= $filter_sort == 'terlama' ? 'selected' : '' ?>>Terlama</option>
                            <option value="termahal" <?= $filter_sort == 'termahal' ? 'selected' : '' ?>>Termahal</option>
                            <option value="termurah" <?= $filter_sort == 'termurah' ? 'selected' : '' ?>>Termurah</option>
                        </select>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Transaksi</th>
                                <th>Tanggal/Waktu</th>
                                <th>Nominal (Rp)</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($transaksi) > 0): ?>
                                <?php $no = $offset + 1; foreach ($transaksi as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>#<?= str_pad($row['id'], 9, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= formatTanggal($row['tanggal']) ?></td>
                                    <td><?= formatRupiah($row['nominal']) ?></td>
                                    <td>
                                        <span class="badge <?= $row['jenis'] == 'Pemasukan' ? 'badge-success' : 'badge-danger' ?>">
                                            <?= $row['jenis'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action btn-view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px;">
                                        <div style="font-size: 48px; margin-bottom: 10px;">📊</div>
                                        <div>Tidak ada data transaksi</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&jenis=<?= urlencode($filter_jenis) ?>&sort=<?= urlencode($filter_sort) ?>">«</a>
                    <?php else: ?>
                        <span class="disabled">«</span>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&jenis=<?= urlencode($filter_jenis) ?>&sort=<?= urlencode($filter_sort) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&jenis=<?= urlencode($filter_jenis) ?>&sort=<?= urlencode($filter_sort) ?>">»</a>
                    <?php else: ?>
                        <span class="disabled">»</span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>'''