<?php
// transaksi/hapus.php
require_once '../connection.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ./");
exit;
?>