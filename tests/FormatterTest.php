<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Formatter.php';

class FormatterTest extends TestCase
{
    public function testAmountFormatting()
    {
        $f = new Formatter();
        $this->assertEquals('1 234,57', $f->amount(1234.567));
    }

    public function testHoursFormatting()
    {
        $f = new Formatter();
        $this->assertEquals('2:30', $f->hours(2.5));
        $this->assertEquals('0:45', $f->hours(0.75));
    }

    public function testPadRightAndLeft()
    {
        $f = new Formatter();
        $this->assertEquals('abc   ', $f->pad('abc', 6, false));
        $this->assertEquals('   abc', $f->pad('abc', 6, true));
    }
}
