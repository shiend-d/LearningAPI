<?php
// api/bahan/update.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
  http_response_code(405);
  echo json_encode(["message" => "Method tidak diizinkan."]);
  exit;
}

include_once '../../config/Database.php';
include_once '../../models/BahanBaku.php';

$database = new Database();
$db = $database->getConnection();

$bahan = new BahanBaku($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate data
if (
  !empty($data->id) &&
  !empty($data->nama) &&
  !empty($data->tipe) &&
  isset($data->stok) &&
  !empty($data->harga_satuan)
) {
  // Set property values
  $bahan->id = (int)$data->id;
  $bahan->nama = $data->nama;
  $bahan->tipe = $data->tipe;
  $bahan->stok = (int)$data->stok;
  $bahan->harga_satuan = (int)$data->harga_satuan;

  // Update
  if ($bahan->update()) {
    http_response_code(200);
    echo json_encode([
      "status" => "success",
      "message" => "Bahan baku berhasil diperbarui."
    ]);
  } else {
    http_response_code(503);
    echo json_encode([
      "status" => "error",
      "message" => "Gagal memperbarui bahan baku."
    ]);
  }
} else {
  http_response_code(400);
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak lengkap."
  ]);
}
