# Upgrade Notes

## Inventory
- Updated to PHP 8.4.
- Moved all classes to `src/` under `Timesheet` namespace.
- Composer autoload configured (PSR-4).
- Legacy class names kept via `class_alias` in `bootstrap.php`.

## Security findings
- None identified during upgrade.

## Observations
- Deprecated string offset syntax `$line[0]{0}` replaced.
- Deprecated `utf8_decode` in `Formatter::pad` replaced with `mb_strlen`.
- Deprecated `fgetcsv` default escape parameter supplied.
- Deprecated variable interpolation `${ref}` fixed.
- Type casting added for `rate`, `minimum_hours`, and `discount` in `Customer` to satisfy strict property types.

## Uncertainties
- None.
