<?php
// api/bahan/read.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  echo json_encode(["message" => "Method tidak diizinkan."]);
  exit;
}

include_once '../../config/Database.php';
include_once '../../models/BahanBaku.php';

$database = new Database();
$db = $database->getConnection();

$bahan = new BahanBaku($db);

// Get query parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? $_GET['search'] : "";
$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "terbaru";

$offset = ($page - 1) * $limit;

// Get data
$stmt = $bahan->read($search, $tipe, $sort, $limit, $offset);
$num = $stmt->rowCount();

// Get total for pagination
$total = $bahan->count($search, $tipe);
$totalPages = ceil($total / $limit);

if ($num > 0) {
  $bahan_arr = [];

  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    extract($row);

    $bahan_item = [
      "id" => $id,
      "id_formatted" => '#' . str_pad($id, 9, '0', STR_PAD_LEFT),
      "nama" => $nama,
      "tipe" => $tipe,
      "stok" => (int)$stok,
      "harga_satuan" => (int)$harga_satuan,
      "harga_formatted" => 'Rp ' . number_format($harga_satuan, 0, ',', '.'),
      "created_at" => $created_at
    ];

    array_push($bahan_arr, $bahan_item);
  }

  http_response_code(200);
  echo json_encode([
    "status" => "success",
    "data" => $bahan_arr,
    "pagination" => [
      "current_page" => $page,
      "total_pages" => $totalPages,
      "total_records" => $total,
      "limit" => $limit
    ]
  ]);
} else {
  http_response_code(404);
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak ditemukan."
  ]);
}
