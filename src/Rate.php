<?php
declare(strict_types=1);

namespace Timesheet;

class Rate
{
    public Money $perHour;
    public float $minimumHours;

    public function __construct(Money $perHour, float $minimumHours = 0)
    {
        $this->perHour = $perHour;
        $this->minimumHours = $minimumHours;
    }

    public function charge(float $hours): Money
    {
        if ($hours < $this->minimumHours) {
            $hours = $this->minimumHours;
        }
        return $this->perHour->multiply($hours);
    }
}
