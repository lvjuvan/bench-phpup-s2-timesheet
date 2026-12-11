<?php
declare(strict_types=1);

namespace Timesheet;

use Timesheet\Formatter;
use RuntimeException;

/**
 * An amount of money in one currency. Amounts are floats in whole currency units.
 */
class Money
{
    private float $amount;
    private string $currency;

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
            throw new RuntimeException('Currency mismatch: ' . $this->currency . ' vs ' . $other->currency);
        }
    }

    public function format(): string
    {
        return Formatter::amount($this->amount) . ' ' . $this->currency;
    }

    /**
     * Sum a list of Money objects.
     */
    public static function sum(array $list, string $currency = 'SEK'): self
    {
        $total = new self(0.0, $currency);
        foreach ($list as $m) {
            $total = $total->add($m);
        }
        return $total;
    }

    // Getters for possible external use
    public function getAmount(): float { return $this->amount; }
    public function getCurrency(): string { return $this->currency; }
}
