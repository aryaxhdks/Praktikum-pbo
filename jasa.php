<?php

namespace pbo\marketplace;

require_once('./propertyConstant.php');
require_once('./payment.php');

use pbo\marketplace\Produk;
use pbo\marketplace\Payment;

class jasa {
    use Produk;

    public function payment(Payment $Payment) {
        return $Payment->pay();
    }
}