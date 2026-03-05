<?php
// api/transaksi/delete.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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
if (!empty($data->id)) {
  // Set property values
  $transaksi->id = (int)$data->id;

  // Delete
  if ($transaksi->delete()) {
    http_response_code(200);
    echo json_encode([
      "status" => "success",
      "message" => "Transaksi berhasil dihapus."
    ]);
  } else {
    http_response_code(503);
    echo json_encode([
      "status" => "error",
      "message" => "Gagal menghapus transaksi."
    ]);
  }
} else {
  http_response_code(400);
  echo json_encode([
    "status" => "error",
    "message" => "ID transaksi tidak ditemukan."
  ]);
}
