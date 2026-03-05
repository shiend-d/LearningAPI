<?php
// models/BahanBaku.php
class BahanBaku
{
  private $conn;
  private $table_name = "bahan_baku";

  public $id;
  public $nama;
  public $tipe;
  public $stok;
  public $harga_satuan;

  public function __construct($db)
  {
    $this->conn = $db;
  }

  public function read($search = "", $filter_tipe = "", $sort = "terbaru", $limit = 10, $offset = 0)
  {
    $where = [];
    $params = [];

    if (!empty($search)) {
      $where[] = "(nama LIKE ? OR tipe LIKE ?)";
      $params[] = "%$search%";
      $params[] = "%$search%";
    }

    if (!empty($filter_tipe)) {
      $where[] = "tipe = ?";
      $params[] = $filter_tipe;
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $orderBy = "ORDER BY ";
    switch ($sort) {
      case 'termahal':
        $orderBy .= "harga_satuan DESC";
        break;
      case 'termurah':
        $orderBy .= "harga_satuan ASC";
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

  public function count($search = "", $filter_tipe = "")
  {
    $where = [];
    $params = [];

    if (!empty($search)) {
      $where[] = "(nama LIKE ? OR tipe LIKE ?)";
      $params[] = "%$search%";
      $params[] = "%$search%";
    }

    if (!empty($filter_tipe)) {
      $where[] = "tipe = ?";
      $params[] = $filter_tipe;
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

  public function getTipeList()
  {
    $query = "SELECT DISTINCT tipe FROM " . $this->table_name . " WHERE tipe IS NOT NULL AND tipe != '' ORDER BY tipe";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
  }

  public function readOne()
  {
    $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(1, $this->id);
    $stmt->execute();
    return $stmt;
  }

  public function create()
  {
    $query = "INSERT INTO " . $this->table_name . " 
                  (nama, tipe, stok, harga_satuan, created_at) 
                  VALUES (?, ?, ?, ?, NOW())";
    $stmt = $this->conn->prepare($query);

    if ($stmt->execute([$this->nama, $this->tipe, $this->stok, $this->harga_satuan])) {
      return true;
    }
    return false;
  }

  public function update()
  {
    $query = "UPDATE " . $this->table_name . " 
                  SET nama = ?, tipe = ?, stok = ?, harga_satuan = ? 
                  WHERE id = ?";
    $stmt = $this->conn->prepare($query);

    if ($stmt->execute([$this->nama, $this->tipe, $this->stok, $this->harga_satuan, $this->id])) {
      return true;
    }
    return false;
  }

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
