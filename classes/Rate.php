<?php
/**
 * An hourly rate, optionally with a minimum charge per entry (in hours).
 */
class Rate
{
    public $perHour;
    public $minimumHours;

    function __construct($perHour, $minimumHours = 0)
    {
        $this->perHour = $perHour;
        $this->minimumHours = $minimumHours;
    }

    function charge($hours)
    {
        if ($hours < $this->minimumHours) {
            $hours = $this->minimumHours;
        }
        return $this->perHour->multiply($hours);
    }
}
