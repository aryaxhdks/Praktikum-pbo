<?php
namespace pbo\marketplace;

trait Produk {
    // Property
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    // Constant pengganti
    public function pajak() {
        return 0.11 * 100;
    }

    // Constructor
    public function __construct() {
    }

    // Setter
    public function setkode($kode) {
        $this->kode = $kode;
        return $this;
    }

    public function setnama($nama) {
        $this->nama = $nama;
        return $this;
    }

    public function setharga($harga) {
        if ($harga <= 0) {
            echo "Harga tidak boleh 0";
            exit();
        }
        $this->harga = $harga;
        return $this;
    }

    public function setstok($stok) {
        if ($stok <= 0) {
            echo "Stok tidak boleh 0";
            exit();
        }
        $this->stok = $stok;
        return $this;
    }

    // Getter
    public function getkode() {
        return $this->kode;
    }

    public function getnama() {
        return $this->nama;
    }

    public function getharga() {
        return $this->harga;
    }

    public function getstok() {
        return $this->stok;
    }

    // Total
    public function total() {
        return $this->harga + ($this->harga * 0.11);
    }
}