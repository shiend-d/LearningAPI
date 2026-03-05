<?php
// api/transaksi/update.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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
  !empty($data->id) &&
  !empty($data->jenis) &&
  !empty($data->nominal) &&
  !empty($data->kategori) &&
  in_array($data->jenis, ['Pemasukan', 'Pengeluaran'])
) {
  // Set property values
  $transaksi->id = (int)$data->id;
  $transaksi->jenis = $data->jenis;
  $transaksi->nominal = (int)$data->nominal;
  $transaksi->kategori = $data->kategori;
  $transaksi->detail = !empty($data->detail) ? $data->detail : "";

  // Update
  if ($transaksi->update()) {
    http_response_code(200);
    echo json_encode([
      "status" => "success",
      "message" => "Transaksi berhasil diperbarui."
    ]);
  } else {
    http_response_code(503);
    echo json_encode([
      "status" => "error",
      "message" => "Gagal memperbarui transaksi."
    ]);
  }
} else {
  http_response_code(400);
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak lengkap atau jenis tidak valid."
  ]);
}
