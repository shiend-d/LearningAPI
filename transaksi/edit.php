<?php
// transaksi/edit.php
require_once '../connection.php';

$id = $_GET['id'] ?? 0;

// Ambil data transaksi
$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    header("Location: ./");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $nominal = (int) str_replace('.', '', $_POST['nominal']);
    $kategori = $_POST['kategori'];
    $detail = $_POST['detail'];

    $sql = "UPDATE transaksi SET tanggal = ?, jenis = ?, nominal = ?, kategori = ?, detail = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$tanggal, $jenis, $nominal, $kategori, $detail, $id])) {
        header("Location: ./");
        exit;
    } else {
        $error = "Gagal mengupdate transaksi";
    }
}

// Format tanggal untuk input datetime-local
$tanggal_input = date('Y-m-d\TH:i', strtotime($transaksi['tanggal']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - Dasasena Admin</title>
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
                <a href="../index.php" class="nav-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
                <a href="./" class="nav-item active"><i class="fas fa-chart-line"></i><span>Keuangan</span></a>
                <a href="../produk/" class="nav-item"><i class="fas fa-box"></i><span>Produk</span></a>
                <a href="../bahan/" class="nav-item"><i class="fas fa-warehouse"></i><span>Stok & Bahan</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="header">
                <div class="breadcrumb">
                    <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
                    <span>/</span>
                    <a href="./">Keuangan</a>
                    <span>/</span>
                    <span>Edit Transaksi</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Edit Transaksi #<?= str_pad($transaksi['id'], 9, '0', STR_PAD_LEFT) ?></h2>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tanggal/Waktu</label>
                            <input type="datetime-local" name="tanggal" class="form-control" required 
                                   value="<?= $tanggal_input ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="jenis" class="form-control" required>
                                <option value="Pemasukan" <?= $transaksi['jenis'] == 'Pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                                <option value="Pengeluaran" <?= $transaksi['jenis'] == 'Pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="text" name="nominal" class="form-control" required 
                                   value="<?= number_format($transaksi['nominal'], 0, ',', '.') ?>" 
                                   id="nominal" onkeyup="formatRupiahInput(this)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" 
                                   value="<?= htmlspecialchars($transaksi['kategori']) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Detail Transaksi</label>
                        <textarea name="detail" class="form-control" rows="4"><?= htmlspecialchars($transaksi['detail']) ?></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <a href="./" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    function formatRupiahInput(input) {
        let value = input.value.replace(/[^\d]/g, '');
        input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    </script>
</body>
</html>