<?php
// bahan/edit.php
require_once '../connection.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM bahan_baku WHERE id = ?");
$stmt->execute([$id]);
$bahan = $stmt->fetch();

if (!$bahan) {
    header("Location: ./");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe'];
    $stok = $_POST['stok'];
    $harga_satuan = (int) str_replace('.', '', $_POST['harga_satuan']);

    $sql = "UPDATE bahan_baku SET nama = ?, tipe = ?, stok = ?, harga_satuan = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nama, $tipe, $stok, $harga_satuan, $id])) {
        header("Location: ./");
        exit;
    } else {
        $error = "Gagal mengupdate bahan baku";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Baku - Dasasena Admin</title>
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
                <a href="../produk/" class="nav-item"><i class="fas fa-box"></i><span>Produk</span></a>
                <a href="./" class="nav-item active"><i class="fas fa-warehouse"></i><span>Stok & Bahan</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="header">
                <div class="breadcrumb">
                    <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
                    <span>/</span>
                    <a href="./">Stok & Bahan</a>
                    <span>/</span>
                    <span>Edit Bahan</span>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Edit Bahan Baku #<?= str_pad($bahan['id'], 9, '0', STR_PAD_LEFT) ?></h2>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Nama Bahan Baku</label>
                        <input type="text" name="nama" class="form-control" required 
                               value="<?= htmlspecialchars($bahan['nama']) ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tipe</label>
                            <input type="text" name="tipe" class="form-control" 
                                   value="<?= htmlspecialchars($bahan['tipe']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stok</label>
                            <input type="text" name="stok" class="form-control" required 
                                   value="<?= htmlspecialchars($bahan['stok']) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga Satuan (Rp)</label>
                        <input type="text" name="harga_satuan" class="form-control" required 
                               value="<?= number_format($bahan['harga_satuan'], 0, ',', '.') ?>" 
                               id="harga" onkeyup="formatRupiahInput(this)">
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <a href="./" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Bahan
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


