<?php 
require_once 'app/Models/pelanggan.php';

class PelangganController{
    public function daftarPelanggan(){
        $pelanggan = new Pelanggan();
        $data = $pelanggan->tampilkanSemuaPelanggan();
        require 'app/Views/pelangganViews.php';
    }
}
?>