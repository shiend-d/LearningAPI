<?php
// produk/tambah.php
require_once '../connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = (int) str_replace('.', '', $_POST['harga']);
    $stok = (int) $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $sql = "INSERT INTO produk (nama, harga, stok, deskripsi) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nama, $harga, $stok, $deskripsi])) {
        header("Location: ./");
        exit;
    } else {
        $error = "Gagal menambahkan produk";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Dasasena Admin</title>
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
                <a href="../transaksi/" class="nav-item"><i class="fas fa-chart-line"></i><span>Keuangan</span></a>
                <a href="./" class="nav-item active"><i class="fas fa-box"></i><span>Produk</span></a>
                <a href="../bahan/" class="nav-item"><i class="fas fa-warehouse"></i><span>Stok & Bahan</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="header">
                <div class="breadcrumb">
                    <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
                    <span>/</span>
                    <a href="./">Produk</a>
                    <span>/</span>
                    <span>Tambah Produk</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Tambah Produk Baru</h2>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required 
                               placeholder="Masukkan nama produk">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Harga Produk (Rp)</label>
                            <input type="text" name="harga" class="form-control" required 
                                   placeholder="0" id="harga" onkeyup="formatRupiahInput(this)">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" required 
                                   placeholder="0" min="0">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="5" 
                                  placeholder="Masukkan deskripsi lengkap produk..."></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <a href="./" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Produk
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