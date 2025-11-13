<?php
require_once 'config/database.php';

class Produk {
    private $connect;

    public function __construct() {
        $database = new Database();
        $this->connect = $database->getConnection();
    }

    public function tampilkanSemuaProduk(){
        $sql = "SELECT * FROM barang";
        $result = $this->connect->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>

!