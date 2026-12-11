<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Money.php';
require_once __DIR__ . '/../classes/Formatter.php';

class MoneyTest extends TestCase
{
    public function testConstructionAndFormat()
    {
        $m = new Money(1234.567, 'SEK');
        $this->assertEquals(1234.567, $m->amount);
        $this->assertEquals('SEK', $m->currency);
        $this->assertEquals('1 234,57 SEK', $m->format());
    }

    public function testAddAndMultiply()
    {
        $a = new Money(10, 'SEK');
        $b = new Money(5, 'SEK');
        $c = $a->add($b);
        $this->assertEquals(15, $c->amount);
        $d = $c->multiply(2);
        $this->assertEquals(30, $d->amount);
    }

    public function testRound()
    {
        $m = new Money(10.1234, 'SEK');
        $r = $m->round();
        $this->assertEquals(10.12, $r->amount);
    }

    public function testCurrencyMismatchThrows()
    {
        $this->expectException(Error::class);
        $a = new Money(1, 'SEK');
        $b = new Money(1, 'USD');
        $a->add($b);
    }

    public function testStaticSum()
    {
        $list = [new Money(5, 'SEK'), new Money(7, 'SEK')];
        $total = Money::sum($list, 'SEK');
        $this->assertEquals(12, $total->amount);
    }
}
