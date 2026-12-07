<?php
class Invoice
{
    var $customer;
    var $lines = array();
    var $number;
    var $date;

    function Invoice($customer, $number, $date)
    {
        $this->customer = $customer;
        $this->number = $number;
        $this->date = $date;
    }

    function addEntry($entry)
    {
        $rate = new Rate(new Money($this->customer->rate), $this->customer->minimum);
        $amount = $rate->charge($entry->hours);
        $this->lines[] = array('entry' => $entry, 'amount' => $amount);
    }

    function subtotal()
    {
        $amounts = array();
        foreach ($this->lines as $l) {
            $amounts[] = $l['amount'];
        }
        $sum = Money::sum($amounts);
        if ($this->customer->discount) {
            $sum = $sum->multiply(1 - $this->customer->discount / 100);
        }
        return $sum->round();
    }

    function vat()
    {
        return $this->subtotal()->multiply(Vat::rateFor($this->customer->country))->round();
    }

    function total()
    {
        return $this->subtotal()->add($this->vat());
    }

    function hours()
    {
        $h = 0;
        foreach ($this->lines as $l) {
            $h += $l['entry']->hours;
        }
        return $h;
    }

    function render()
    {
        $c = $this->customer;
        $out = "INVOICE {$this->number}    Date: {$this->date}\n";
        $out .= "To: {$c->name} ({$c->code})\n";
        if ($c->reference) {
            $ref = $c->reference;
            $out .= "Your reference: ${ref}\n";
        }
        $out .= str_repeat('-', 64) . "\n";
        usort($this->lines, create_function('$a,$b', 'return strcmp($a["entry"]->date . $a["entry"]->person, $b["entry"]->date . $b["entry"]->person);'));
        foreach ($this->lines as $l) {
            $e = $l['entry'];
            $out .= Formatter::pad($e->date, 11) . Formatter::pad($e->person, 10)
                . Formatter::pad(Formatter::hours($e->hours), 7, true) . '  '
                . Formatter::pad(substr($e->text, 0, 22), 22)
                . Formatter::pad(Formatter::amount($l['amount']->amount), 12, true) . "\n";
        }
        $out .= str_repeat('-', 64) . "\n";
        $out .= Formatter::pad('Hours', 30) . Formatter::pad(Formatter::hours($this->hours()), 34, true) . "\n";
        if ($c->discount) {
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
