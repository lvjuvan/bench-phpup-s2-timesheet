<?php
declare(strict_types=1);

namespace Timesheet;

class TimeEntry
{
    public string $date;
    public string $customer;
    public string $person;
    public float $hours;
    public string $text;

    public function __construct(array $row)
    {
        list($this->date, $this->customer, $this->person, $hours, $this->text) = $row;
        $this->hours = (float) str_replace(',', '.', $hours);
    }

    public function month(): string
    {
        return substr($this->date, 0, 7);
    }
}
