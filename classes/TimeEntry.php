<?php
class TimeEntry
{
    var $date;
    var $customer;
    var $person;
    var $hours;
    var $text;

    function TimeEntry($row)
    {
        list($this->date, $this->customer, $this->person, $hours, $this->text) = $row;
        $this->hours = (float) str_replace(',', '.', $hours);
    }

    function month()
    {
        return substr($this->date, 0, 7);
    }
}
