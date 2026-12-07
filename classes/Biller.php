<?php
/**
 * Groups time entries per customer and builds the invoices.
 */
class Biller
{
    var $registry;
    var $firstNumber;
    var $warnings = array();

    function Biller($registry, $firstNumber)
    {
        $this->registry = $registry;
        $this->firstNumber = $firstNumber;
    }

    function bill($rows, $date, $onlyCustomer = null)
    {
        $byCustomer = array();
        foreach ($rows as $row) {
            $entry = new TimeEntry($row);
            $customer = $this->registry->find($entry->customer);
            if ($customer == null) {
                $this->warnings[] = "unknown customer '{$entry->customer}' on {$entry->date}, skipped";
                continue;
            }
            if ($onlyCustomer && $customer->code != $onlyCustomer) {
                continue;
            }
            $byCustomer[$customer->code][] = $entry;
        }
        ksort($byCustomer);
        $invoices = array();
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
