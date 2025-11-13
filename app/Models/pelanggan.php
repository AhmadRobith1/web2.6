<?php 
require_once 'config/database.php';

class Pelanggan{
    private $connect;

    public function __construct() {
        $database = new Database();
        $this->connect = $database->getConnection();
    }

    public function tampilkanSemuaPelanggan(){
        $sql = "SELECT * FROM pelanggan";
        $result = $this->connect->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>