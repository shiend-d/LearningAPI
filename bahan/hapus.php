<?php
// bahan/hapus.php
require_once '../connection.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM bahan_baku WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ./");
exit;
?>