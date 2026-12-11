<?php
/**
 * An hourly rate, optionally with a minimum charge per entry (in hours).
 */
class Rate
{
    public Money $perHour;
    public int $minimumHours;

    public function __construct(Money $perHour, int $minimumHours = 0)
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
