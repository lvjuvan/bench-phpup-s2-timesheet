<?php
class Customer
{
    var $code;
    var $name;
    var $country;
    var $rate;
    var $minimum;
    var $reference;

    function Customer($code, $data)
    {
        $this->code = $code;
        $this->name = $data['name'];
        $this->country = isset($data['country']) ? $data['country'] : 'SE';
        $this->rate = $data['rate'];
        $this->minimum = isset($data['minimum_hours']) ? $data['minimum_hours'] : 0;
        if (isset($data['reference'])) {
            $this->reference = $data['reference'];
        }
        if (isset($data['discount'])) {
            $this->discount = $data['discount'];
        }
    }
}
