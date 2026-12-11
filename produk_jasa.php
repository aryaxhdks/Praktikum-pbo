
<?php

require('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./qris.php');

use pbo\marketplace\jasa;
use pbo\marketplace\VirtualAccount;
use pbo\marketplace\qris;

// Object
$produk = new jasa();

$produk->setkode('P001')
       ->setnama('Laptop')
       ->setharga(1000000)
       ->setstok(5);

// Hasil
echo "Produk: " . $produk->getnama();
echo "<br/>";
echo "Harga: " . $produk->getharga();
echo "<br/>";
echo "Stok: " . $produk->getstok();
echo "<br/>";
echo "Pajak: " . $produk->pajak() . "%";
echo "<br/><br/>";
echo "Total harga setelah pajak: Rp." . $produk->total();

echo "<br/><br/>";
echo "Metode Pembayaran: " . $produk->payment(new VirtualAccount());
echo "<br/><br/>";
echo "Metode Pembayaran: " . $produk->payment(new Qris());
?>