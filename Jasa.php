<?php

namespace Pbo\Marketplace;

require("./PropertyConstant.php");
require_once("./payment.php");

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa
{
    use Produk;

    public function Payment(Payment $payment)
    {
        return $payment->pay();
    }
}
