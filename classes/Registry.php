<?php
/**
 * The customer register, read from customers.ini.
 */
class Registry
{
    var $customers = array();
    var $default;

    function load($file)
    {
        $data = parse_ini_file($file, true);
        foreach ($data as $code => $row) {
            if ($code == 'default') {
                $this->default = $code;
            }
            $this->customers[$code] = new Customer($code, $row);
        }
        return $this;
    }

    function find($code)
    {
        if (isset($this->customers[$code])) {
            return $this->customers[$code];
        }
        // Old exports use numeric customer ids; 0 or anything unknown goes to the default.
        if ($code == 0) {
            return $this->customers[$this->default];
        }
        return null;
    }

    function instance()
    {
        static $reg;
        if (!$reg) {
            $reg = new Registry();
            $reg->load(TS_ROOT . '/customers.ini');
        }
        return $reg;
    }
}
