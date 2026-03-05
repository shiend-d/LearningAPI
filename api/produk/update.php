<?php
// YusufAbdrrahman - 2470006111102
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
  http_response_code(405);
  echo json_encode(["message" => "Method tidak diizinkan."]);
  exit;
}

include_once '../../config/Database.php';
include_once '../../models/Produk.php';

$database = new Database();
$db = $database->getConnection();

$produk = new Produk($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate data
if (
  !empty($data->id) &&
  !empty($data->nama) &&
  !empty($data->harga) &&
  isset($data->stok)
) {
  // Set property values
  $produk->id = (int)$data->id;
  $produk->nama = $data->nama;
  $produk->harga = (int)$data->harga;
  $produk->stok = (int)$data->stok;
  $produk->deskripsi = !empty($data->deskripsi) ? $data->deskripsi : "";

  // Update
  if ($produk->update()) {
    http_response_code(200);
    echo json_encode([
      "status" => "success",
      "message" => "Produk berhasil diperbarui."
    ]);
  } else {
    http_response_code(503);
    echo json_encode([
      "status" => "error",
      "message" => "Gagal memperbarui produk."
    ]);
  }
} else {
  http_response_code(400);
  echo json_encode([
    "status" => "error",
    "message" => "Data tidak lengkap."
  ]);
}
