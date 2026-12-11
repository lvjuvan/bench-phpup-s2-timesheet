<?php
declare(strict_types=1);

namespace Timesheet;

use RuntimeException;

/**
 * Represents an invoice for a customer.
 */
class Invoice
{
    private Customer $customer;
    /** @var array<int, array{entry: TimeEntry, amount: Money}> */
    private array $lines = [];
    private int $number;
    private string $date;

    public function __construct(Customer $customer, int $number, string $date)
    {
        $this->customer = $customer;
        $this->number = $number;
        $this->date = $date;
    }

    public function addEntry(TimeEntry $entry): void
    {
        $rate = new Rate($this->customer->rate, $this->customer->minimum);
        $amount = $rate->charge($entry->hours);
        $this->lines[] = ['entry' => $entry, 'amount' => $amount];
    }

    public function subtotal(): Money
    {
        $amounts = [];
        foreach ($this->lines as $l) {
            $amounts[] = $l['amount'];
        }
        $sum = Money::sum($amounts);
        if ($this->customer->discount !== null) {
            $sum = $sum->multiply(1 - $this->customer->discount / 100);
        }
        return $sum->round();
    }

    public function vat(): Money
    {
        return $this->subtotal()
            ->multiply(Vat::rateFor($this->customer->country))
            ->round();
    }

    public function total(): Money
    {
        return $this->subtotal()->add($this->vat());
    }

    public function hours(): float
    {
        $h = 0.0;
        foreach ($this->lines as $l) {
            $h += $l['entry']->hours;
        }
        return $h;
    }

    public function render(): string
    {
        $c = $this->customer;
        $out = "INVOICE {$this->number}    Date: {$this->date}\n";
        $out .= "To: {$c->name} ({$c->code})\n";
        if ($c->reference !== null) {
            $out .= "Your reference: {$c->reference}\n";
        }
        $out .= str_repeat('-', 64) . "\n";
        // Sort lines by date then person using anonymous function.
        usort($this->lines, function (array $a, array $b): int {
            $da = $a['entry']->date . $a['entry']->person;
            $db = $b['entry']->date . $b['entry']->person;
            return strcmp($da, $db);
        });
        foreach ($this->lines as $l) {
            $e = $l['entry'];
            $out .= Formatter::pad($e->date, 11)
                . Formatter::pad($e->person, 10)
                . Formatter::pad(Formatter::hours($e->hours), 7, true)
                . '  '
                . Formatter::pad(substr($e->text, 0, 22), 22)
                . Formatter::pad(Formatter::amount($l['amount']->getAmount()), 12, true)
                . "\n";
        }
        $out .= str_repeat('-', 64) . "\n";
        $out .= Formatter::pad('Hours', 30) . Formatter::pad(Formatter::hours($this->hours()), 34, true) . "\n";
        if ($c->discount !== null) {
            $out .= Formatter::pad('Discount', 30) . Formatter::pad($c->discount . ' %', 34, true) . "\n";
        }
        $out .= Formatter::pad('Subtotal', 30) . Formatter::pad($this->subtotal()->format(), 34, true) . "\n";
        $out .= Formatter::pad('VAT ' . (Vat::rateFor($c->country) * 100) . ' %', 30) . Formatter::pad($this->vat()->format(), 34, true) . "\n";
        $out .= Formatter::pad('TOTAL', 30) . Formatter::pad($this->total()->format(), 34, true) . "\n";
        $note = Vat::note($c->country);
        if ($note) {
            $out .= $note . "\n";
        }
        return $out;
    }
}
?>