<?php
// models/Transaksi.php
class Transaksi
{
  private $conn;
  private $table_name = "transaksi";

  public $id;
  public $jenis;
  public $nominal;
  public $kategori;
  public $detail;

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // READ all
  public function read($search = "", $filter_jenis = "", $sort = "terbaru", $limit = 10, $offset = 0)
  {
    $where = [];
    $params = [];

    if (!empty($search)) {
      $where[] = "(kategori LIKE ? OR detail LIKE ?)";
      $params[] = "%$search%";
      $params[] = "%$search%";
    }

    if (!empty($filter_jenis)) {
      $where[] = "jenis = ?";
      $params[] = $filter_jenis;
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    // Sorting
    $orderBy = "ORDER BY ";
    switch ($sort) {
      case 'termahal':
        $orderBy .= "nominal DESC";
        break;
      case 'termurah':
        $orderBy .= "nominal ASC";
        break;
      case 'terlama':
        $orderBy .= "created_at ASC";
        break;
      case 'terbaru':
      default:
        $orderBy .= "created_at DESC";
        break;
    }

    $query = "SELECT * FROM " . $this->table_name . " $whereClause $orderBy LIMIT ? OFFSET ?";
    $stmt = $this->conn->prepare($query);

    $paramIndex = 1;
    foreach ($params as $param) {
      $stmt->bindValue($paramIndex++, $param);
    }
    $stmt->bindValue($paramIndex++, $limit, PDO::PARAM_INT);
    $stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt;
  }

  // COUNT for pagination
  public function count($search = "", $filter_jenis = "")
  {
    $where = [];
    $params = [];

    if (!empty($search)) {
      $where[] = "(kategori LIKE ? OR detail LIKE ?)";
      $params[] = "%$search%";
      $params[] = "%$search%";
    }

    if (!empty($filter_jenis)) {
      $where[] = "jenis = ?";
      $params[] = $filter_jenis;
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " $whereClause";
    $stmt = $this->conn->prepare($query);

    foreach ($params as $index => $param) {
      $stmt->bindValue($index + 1, $param);
    }

    $stmt->execute();
    $row = $stmt->fetch();
    return $row['total'];
  }

  // READ one
  public function readOne()
  {
    $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(1, $this->id);
    $stmt->execute();
    return $stmt;
  }

  // CREATE
  public function create()
  {
    $query = "INSERT INTO " . $this->table_name . " 
                  (jenis, nominal, kategori, detail, created_at) 
                  VALUES (?, ?, ?, ?, NOW())";
    $stmt = $this->conn->prepare($query);

    if ($stmt->execute([$this->jenis, $this->nominal, $this->kategori, $this->detail])) {
      return true;
    }
    return false;
  }

  // UPDATE
  public function update()
  {
    $query = "UPDATE " . $this->table_name . " 
                  SET jenis = ?, nominal = ?, kategori = ?, detail = ? 
                  WHERE id = ?";
    $stmt = $this->conn->prepare($query);

    if ($stmt->execute([$this->jenis, $this->nominal, $this->kategori, $this->detail, $this->id])) {
      return true;
    }
    return false;
  }

  // DELETE
  public function delete()
  {
    $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
    $stmt = $this->conn->prepare($query);

    if ($stmt->execute([$this->id])) {
      return true;
    }
    return false;
  }
}
