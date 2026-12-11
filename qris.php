<?php

namespace pbo\marketplace;

require_once('./payment.php');

use pbo\marketplace\Payment;

class Qris extends Payment {
    public function pay() {
        return "Bayar via Qris";
    }
}