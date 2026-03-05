<?php
// YusufAbdrrahman - 2470006111102
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  echo json_encode(["message" => "Method tidak diizinkan."]);
  exit;
}

include_once '../../config/Database.php';
include_once '../../models/Produk.php';

$database = new Database();
$db = $database->getConnection();

$produk = new Produk($db);

// Get query parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? $_GET['search'] : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "terbaru";

$offset = ($page - 1) * $limit;

// Get data
$stmt = $produk->read($search, $sort, $limit, $offset);
$num = $stmt->rowCount();

// Get total for pagination
$total = $produk->count($search);
$totalPages = ceil($total / $limit);

if ($num > 0) {
  $produk_arr = [];

  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    extract($row);

    $produk_item = [
      "id" => $id,
      "id_formatted" => '#' . str_pad($id, 9, '0', STR_PAD_LEFT),
      "nama" => $nama,
      "harga" => (int)$harga,
      "harga_formatted" => 'Rp ' . number_format($harga, 0, ',', '.'),
      "stok" => (int)$stok,
      "deskripsi" => $deskripsi,
      "created_at" => $created_at
    ];

    array_push($produk_arr, $produk_item);
  }

  http_response_code(200);
  echo json_encode([
    "status" => "success",
    "data" => $produk_arr,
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
