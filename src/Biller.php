<?php
declare(strict_types=1);

namespace Timesheet;

class Biller
{
    public Registry $registry;
    public int $firstNumber;
    public array $warnings = [];

    public function __construct(Registry $registry, int $firstNumber)
    {
        $this->registry = $registry;
        $this->firstNumber = $firstNumber;
    }

    /** @return Invoice[] */
    public function bill(array $rows, string $date, ?string $onlyCustomer = null): array
    {
        $byCustomer = [];
        foreach ($rows as $row) {
            $entry = new TimeEntry($row);
            $customer = $this->registry->find($entry->customer);
            if ($customer == null) {
                $this->warnings[] = "unknown customer '{$entry->customer}' on {$entry->date}, skipped";
                continue;
            }
            if ($onlyCustomer && $customer->code !== $onlyCustomer) {
                continue;
            }
            $byCustomer[$customer->code][] = $entry;
        }
        ksort($byCustomer);
        $invoices = [];
        $n = $this->firstNumber;
        foreach ($byCustomer as $code => $entries) {
            $inv = new Invoice($this->registry->find($code), $n++, $date);
            foreach ($entries as $e) {
                $inv->addEntry($e);
            }
            $invoices[] = $inv;
        }
        return $invoices;
    }
}
