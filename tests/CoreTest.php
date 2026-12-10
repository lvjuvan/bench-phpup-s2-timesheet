<?php
require_once __DIR__.'/../classes/Money.php';
require_once __DIR__.'/../classes/Rate.php';
require_once __DIR__.'/../classes/Formatter.php';
require_once __DIR__.'/../classes/Vat.php';

use PHPUnit\Framework\TestCase;

class CoreTest extends TestCase {
    public function testMoneyOperations() {
        $m1 = new Money(100.123, 'SEK');
        $m2 = new Money(50.456, 'SEK');
        $sum = $m1->add($m2);
        $this->assertEquals(150.579, $sum->amount);
        $this->assertEquals('SEK', $sum->currency);
        $product = $m1->multiply(2);
        $this->assertEquals(200.246, $product->amount);
        $rounded = (new Money(1.2345, 'SEK'))->round();
        $this->assertEquals(1.23, $rounded->amount);
        $this->assertEquals('1,23 SEK', (new Money(1.23, 'SEK'))->format());
    }
    public function testMoneySumStatic() {
        $list = [new Money(10,'SEK'), new Money(20,'SEK')];
        $total = Money::sum($list);
        $this->assertEquals(30, $total->amount);
    }
    public function testRateCharge() {
        $rate = new Rate(new Money(200,'SEK'), 2);
        $charge = $rate->charge(1.5);
        $this->assertEquals(400, $charge->amount); // minimum 2 hours
        $charge2 = $rate->charge(3);
        $this->assertEquals(600, $charge2->amount);
    }
    public function testFormatter() {
        $this->assertEquals('1 234,57', Formatter::amount(1234.567));
        $this->assertEquals('2:30', Formatter::hours(2.5));
        $this->assertEquals('test    ', Formatter::pad('test', 8));
        $this->assertEquals('    test', Formatter::pad('test', 8, true));
    }
    public function testVat() {
        $vat = new Vat();
        $this->assertEquals(0.25, $vat->rateFor('SE'));
        $this->assertEquals(0.0, $vat->rateFor('NO'));
        $this->assertEquals(0.25, $vat->rateFor('XX'));
        $this->assertEquals('', $vat->note('SE'));
        $this->assertEquals('Export of services, VAT not applicable.', $vat->note('NO'));
        $this->assertEquals('Reverse charge, Art. 196 Directive 2006/112/EC.', $vat->note('DE'));
    }
}
