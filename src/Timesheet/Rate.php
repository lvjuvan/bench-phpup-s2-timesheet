<?php
declare(strict_types=1);

namespace Timesheet;

use Timesheet\Money;

/**
 * An hourly rate, optionally with a minimum charge per entry (in hours).
 */
class Rate
{
    private Money $perHour;
    private int $minimumHours;

    public function __construct(Money $perHour, int $minimumHours = 0)
    {
        $this->perHour = $perHour;
        $this->minimumHours = $minimumHours;
    }

    public function charge(float $hours): Money
    {
        $hours = $hours < $this->minimumHours ? (float) $this->minimumHours : $hours;
        return $this->perHour->multiply($hours);
    }
}
