---
# UPGRADE_NOTES.md
---

## Inventory

## Security findings
- **psalm taint analysis**: numerous possible null arguments and mixed types that could lead to runtime errors (e.g., `count` on possibly null, `array_shift` on possibly null, mixed assignments in many classes). While not direct security issues, they indicate lack of type safety.
- **PHPCompatibility scan**:
  - `__autoload` function is deprecated since PHP 7.2 and removed in PHP 8.0 (found in `bootstrap.php`).
  - `create_function()` used in `classes/Invoice.php` (removed in PHP 8.0).
  - Deprecated string interpolation `${var}` in `classes/Invoice.php`.
  - Curly brace array/string offset syntax in `classes/Csv/Reader.php` (removed in PHP 8.0).
  - Triggering `E_USER_ERROR` with `trigger_error()` is deprecated since PHP 8.4 (`classes/Money.php`).
  - Use of `utf8_decode()` deprecated since PHP 8.2 (`classes/Formatter.php`).
  - Various double‑underscore method names in PHPUnit vendor code (warnings, not actionable).
- **General code quality**: many missing type declarations, mixed properties, missing return types, and static method misuse (e.g., `Registry::instance()` called statically). These can hide security vulnerabilities.

## Inventory
- Project name: ownit-bench/timesheet
- Description: Turns timesheet exports into customer invoices (in use since 2011).
- Current PHP version constraint: >=5.6 (from composer.json)
- Entry point script: `bin/invoice.php`
- Bootstrap file: `bootstrap.php` (now uses Composer autoload and provides legacy class aliases).
- Classes have been moved to `src/Timesheet/` with proper namespaces and strict typing.
- Composer autoload configured with PSR‑4 mapping.
- Tests: PHPUnit listed as dev dependency; no test files present.
- No `psalm.xml` existed initially; a minimal one was added.

- Project name: ownit-bench/timesheet
- Description: Turns timesheet exports into customer invoices (in use since 2011).
- Current PHP version constraint: >=5.6 (from composer.json)
- Entry point script: `bin/invoice.php`
- Bootstrap file: `bootstrap.php` which defines `__autoload` to load classes from `classes/` directory using legacy naming (e.g., `Csv_Reader` loads `classes/Csv/Reader.php`).
- Existing class files located in `classes/` directory (e.g., `Biller.php`, `Csv/Reader.php`, etc.).
- Composer autoload not currently configured for these classes; legacy autoload used.
- Tests: PHPUnit is listed as a dev dependency (`phpunit/phpunit` ^9.6). No test files observed yet.
- No `psalm.xml` present.
