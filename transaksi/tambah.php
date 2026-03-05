<?php
// transaksi/tambah.php
require_once '../connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $nominal = (int) str_replace('.', '', $_POST['nominal']);
    $kategori = $_POST['kategori'];
    $detail = $_POST['detail'];

    $sql = "INSERT INTO transaksi (tanggal, jenis, nominal, kategori, detail) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$tanggal, $jenis, $nominal, $kategori, $detail])) {
        header("Location: ./");
        exit;
    } else {
        $error = "Gagal menambahkan transaksi";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Dasasena Admin</title>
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
                    <span>Tambah Transaksi</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Tambah Transaksi Baru</h2>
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
                                   value="<?= date('Y-m-d\TH:i') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="jenis" class="form-control" required>
                                <option value="">Pilih Jenis</option>
                                <option value="Pemasukan">Pemasukan</option>
                                <option value="Pengeluaran">Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="text" name="nominal" class="form-control" required 
                                   placeholder="0" id="nominal" onkeyup="formatRupiahInput(this)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" 
                                   placeholder="Contoh: Penjualan, Operasional">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Detail Transaksi</label>
                        <textarea name="detail" class="form-control" rows="4" 
                                  placeholder="Masukkan detail transaksi..."></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <a href="./" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Transaksi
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