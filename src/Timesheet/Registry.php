<?php
declare(strict_types=1);

namespace Timesheet;

use Timesheet\Customer;

/**
 * The customer register, read from customers.ini.
 */
class Registry
{
    /** @var array<string, Customer> */
    private array $customers = [];
    private string $default = '';

    public function load(string $file): self
    {
        $data = parse_ini_file($file, true);
        foreach ($data as $code => $row) {
            if ($code === 'default') {
                // Store the default section as a fallback customer.
                $this->default = $code;
                $this->customers[$code] = new Customer($code, $row);
                continue;
            }
            $this->customers[$code] = new Customer($code, $row);
        }
        return $this;
    }

    public function find(string $code): ?Customer
    {
        if (isset($this->customers[$code])) {
            return $this->customers[$code];
        }
        // Old exports use numeric customer ids; 0 or unknown goes to default.
        if (($code === '0' || $code === '') && $this->default !== '') {
            return $this->customers[$this->default] ?? null;
        }
        return null;
    }

    /**
     * Singleton accessor used by legacy code.
     */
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
