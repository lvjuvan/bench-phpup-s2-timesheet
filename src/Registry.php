<?php
declare(strict_types=1);

namespace Timesheet;

class Registry
{
    public array $customers = [];
    public string $default;

    public function load(string $file): self
    {
        $data = parse_ini_file($file, true);
        foreach ($data as $code => $row) {
            if ($code === 'default') {
                $this->default = $code;
            }
            $this->customers[$code] = new Customer($code, $row);
        }
        return $this;
    }

    public function find(string $code)
    {
        if (isset($this->customers[$code])) {
            return $this->customers[$code];
        }
        if ($code == 0) {
            return $this->customers[$this->default] ?? null;
        }
        return null;
    }

    public static function instance(): self
    {
        static $reg;
        if (!$reg) {
            $reg = new self();
            $reg->load(TS_ROOT . '/customers.ini');
        }
        return $reg;
    }
}
