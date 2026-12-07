# Timesheet invoicing

Reads a timesheet export (CSV) and the customer register (`customers.ini`) and prints
one invoice per customer, or writes them to `out/` with `--write`.

    php bin/invoice.php examples/2026-11.csv
    php bin/invoice.php examples/2026-11.csv --customer ACME --write

Runs on the PHP 7 server. Rates are per hour, VAT per customer country.
