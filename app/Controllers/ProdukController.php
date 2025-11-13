<?php 
require_once 'app/Models/produk.php';

class ProdukController{
    public function daftarProduk(){
        $produk = new Produk();
        $data = $produk->tampilkanSemuaProduk();
        require 'app/Views/produkViews.php';
    }
}
?>
