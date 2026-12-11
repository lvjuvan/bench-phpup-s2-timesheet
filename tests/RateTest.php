<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Rate.php';
require_once __DIR__ . '/../classes/Money.php';

class RateTest extends TestCase
{
    public function testChargeRespectsMinimum()
    {
        $rate = new Rate(new Money(100, 'SEK'), 2);
        $charge = $rate->charge(1); // below minimum
        $this->assertEquals(200, $charge->amount);
    }

    public function testChargeCalculatesNormally()
    {
        $rate = new Rate(new Money(50, 'SEK'), 0);
        $charge = $rate->charge(3);
        $this->assertEquals(150, $charge->amount);
    }
}
