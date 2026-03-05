<?php
// api/transaksi/create.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(["message" => "Method tidak diizinkan."]);
  exit;
}

include_once '../../config/Database.php';
include_once '../../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();

$transaksi = new Transaksi($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate data
if (
  !empty($data->jenis) &&
  !empty($data->nominal) &&
  !empty($data->kategori) &&
  in_array($data->jenis, ['Pemasukan', 'Pengeluaran'])
) {
  // Set property values
  $transaksi->jenis = $data->jenis;
  $transaksi->nominal = (int)$data->nominal;
  $transaksi->kategori = $data->kategori;
  $transaksi->detail = !empty($data->detail) ? $data->detail : "";

  // Create
  if ($transaksi->create()) {
    http_response_code(201); // Created
    echo json_encode([
      "status" => "success",
      "message" => "Transaksi berhasil ditambahkan."
    ]);
  } else {
    http_response_code(503); // Service Unavailable
    echo json_encode([
      "status" => "error",
      "message" => "Gagal menambahkan transaksi."
    ]);
  }
} else {
  http_response_code(400); // Bad Request
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak lengkap atau jenis tidak valid. Gunakan 'Pemasukan' atau 'Pengeluaran'."
  ]);
}
