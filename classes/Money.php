<?php
/**
 * An amount of money in one currency. Amounts are floats in whole currency units.
 */
class Money
{
    public float $amount;
    public string $currency;

    public function __construct(float $amount, string $currency = 'SEK')
    {
        $this->amount = $amount;
        $this->currency = $currency;
    }

    function add($other)
    {
        $this->assertSameCurrency($other);
        return new Money($this->amount + $other->amount, $this->currency);
    }

    function multiply($factor)
    {
        return new Money($this->amount * $factor, $this->currency);
    }

    function round()
    {
        return new Money(round($this->amount, 2), $this->currency);
    }

    function assertSameCurrency($other)
    {
        if ($other->currency != $this->currency) {
            throw new \Error('Currency mismatch: ' . $this->currency . ' vs ' . $other->currency);
        }
    }

    function format()
    {
        return Formatter::amount($this->amount) . ' ' . $this->currency;
    }

    static function sum($list, $currency = 'SEK')
    {
        $total = new Money(0, $currency);
        foreach ($list as $m) {
            $total = $total->add($m);
        }
        return $total;
    }
}
