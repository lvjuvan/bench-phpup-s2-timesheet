<?php
declare(strict_types=1);

namespace Timesheet;

class Money
{
    public float $amount;
    public string $currency;

    public function __construct(float $amount, string $currency = 'SEK')
    {
        $this->amount = $amount;
        $this->currency = $currency;
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->amount + $other->amount, $this->currency);
    }

    public function multiply(float $factor): self
    {
        return new self($this->amount * $factor, $this->currency);
    }

    public function round(): self
    {
        return new self(round($this->amount, 2), $this->currency);
    }

    private function assertSameCurrency(self $other): void
    {
        if ($other->currency !== $this->currency) {
            trigger_error('Currency mismatch: ' . $this->currency . ' vs ' . $other->currency, E_USER_ERROR);
        }
    }

    public function format(): string
    {
        return Formatter::amount($this->amount) . ' ' . $this->currency;
    }

    public static function sum(array $list, string $currency = 'SEK'): self
    {
        $total = new self(0, $currency);
        foreach ($list as $m) {
            $total = $total->add($m);
        }
        return $total;
    }
}
