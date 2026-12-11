<?php
declare(strict_types=1);

namespace Timesheet;

/**
 * Customer data holder.
 */
class Customer
{
    public string $code;
    public string $name;
    public string $country;
    public Money $rate;
    public int $minimum;
    public ?string $reference = null;
    public ?float $discount = null;

    public function __construct(string $code, array $data)
    {
        $this->code = $code;
        $this->name = $data['name'];
        $this->country = $data['country'] ?? 'SE';
        $this->rate = new Money((float) $data['rate']);
        $this->minimum = isset($data['minimum_hours']) ? (int) $data['minimum_hours'] : 0;
        if (isset($data['reference'])) {
            $this->reference = $data['reference'];
        }
        if (isset($data['discount'])) {
            $this->discount = (float) $data['discount'];
        }
    }
}
