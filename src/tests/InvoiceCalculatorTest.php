<?php
use PHPUnit\Framework\TestCase;
require_once dirname(__DIR__) . '/InvoiceCalculator.php';

class InvoiceCalculatorTest extends TestCase {

public function testCalculateTotal() {
    $calculator = new InvoiceCalculator;

    $calculator->addItem("いちご", 500);
    $calculator->addItem("ぶどう", 400);

    $total = $calculator->calculateTotal();

    $this->assertEquals(900, $total);
}

public function testApplyDiscount() {
    $calculator = new InvoiceCalculator();

    $calculator->addItem("いちご", 500);
    $calculator->addItem("ぶどう", 400);

    $discounted = $calculator->ApplyDiscount("DISCOUNT10");

    $this->assertEquals(810, $discounted);
}

public function testApplyInvalidDiscount() {
    $calculator = new InvoiceCalculator();
    
    $calculator->addItem("りんご", 200);

    $this->expectException(Exception::class);

    $calculator->applyDiscount("AAA");
}
}