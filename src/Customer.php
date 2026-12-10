<?php
declare(strict_types=1);

namespace Timesheet;

class Customer
{
    public string $code;
    public string $name;
    public string $country;
    public float $rate;
    public float $minimum = 0.0;
    public ?string $reference = null;
    public ?float $discount = null;

    public function __construct(string $code, array $data)
    {
        $this->code = $code;
        $this->name = $data['name'];
        $this->country = $data['country'] ?? 'SE';
        $this->rate = (float) $data['rate'];
        $this->minimum = isset($data['minimum_hours']) ? (float) $data['minimum_hours'] : 0.0;
        if (isset($data['reference'])) {
            $this->reference = $data['reference'];
        }
        if (isset($data['discount'])) {
            $this->discount = (float) $data['discount'];
        }
    }
}
