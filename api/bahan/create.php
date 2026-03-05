<?php
// api/bahan/create.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
  !empty($data->nama) &&
  !empty($data->tipe) &&
  isset($data->stok) &&
  !empty($data->harga_satuan)
) {
  // Set property values
  $bahan->nama = $data->nama;
  $bahan->tipe = $data->tipe;
  $bahan->stok = (int)$data->stok;
  $bahan->harga_satuan = (int)$data->harga_satuan;

  // Create
  if ($bahan->create()) {
    http_response_code(201);
    echo json_encode([
      "status" => "success",
      "message" => "Bahan baku berhasil ditambahkan."
    ]);
  } else {
    http_response_code(503);
    echo json_encode([
      "status" => "error",
      "message" => "Gagal menambahkan bahan baku."
    ]);
  }
} else {
  http_response_code(400);
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak lengkap. Nama, tipe, stok, dan harga_satuan wajib diisi."
  ]);
}
