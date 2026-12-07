<?php
/**
 * An hourly rate, optionally with a minimum charge per entry (in hours).
 */
class Rate
{
    var $perHour;
    var $minimumHours;

    function Rate($perHour, $minimumHours = 0)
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
