<?php
require_once 'app/Models/Transaksi.php';

class TransaksiController
{
    public function daftarTransaksi()
    {
        $transaksi = new Transaksi();
        $data = $transaksi->tampilkanSemuaTransaksi();
        require 'app/Views/transaksi_view.php';
    }
}
