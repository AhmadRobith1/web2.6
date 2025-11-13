<?php 
class database {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "dbtoko";
    private $connect;

    public function __construct() {
        $this->connect();
    }
    
    private function connect(){
        $this->connect = new mysqli($this->host,  $this->user,$this->password, $this->dbname);
        if ($this->connect->connect_error) {
            die("Koneksi Gagal : ".$this->connect->connect_error);
        }
    }

    public function getConnection(){
        return $this->connect;
    }
}
?>