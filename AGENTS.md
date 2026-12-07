# Agent playbook: upgrading a legacy PHP service to PHP 8.4

You are working inside a sandbox ("agent box"). The project is at `/work`. You have
no internet access. Only the model server is reachable. Do not try to download
anything; if a dependency is missing, stop and say which one.

## Editing files: line numbers are NOT part of the file

When you read a file, the tool shows a line number in front of every line, for
example `   12→$x = 1;`, `    12<TAB>$x = 1;` or `00012| $x = 1;`. That number and the
separator after it are display only. **Never** put them in what you write: not in an
edit's old or new text, and not in a file you write in full.

- Prefer small, targeted edits over rewriting a whole file.
- After every edit, check the file:
  `php -l <file>` (syntax) for every PHP file you changed,
  and check that no line number leaked into any change:
  `git diff -U0 | rg '^\+\s*\d+(→|\||\t)'` must print nothing.
  If either check fails, fix the file before doing anything else.

## Principle: tools decide, you fill the gaps

Mechanical changes are made by deterministic tools, and every claim of "done" is
checked by tools. You handle what the tools cannot: reading intent, writing tests,
fixing what remains, explaining. Never hand-edit something Rector can do, and never
claim a fix without running the check that proves it.

## Available tools

| Command | Purpose |
|---|---|
| `php5.6`, `php7.4`, `php8.4` (`php` = 8.4) | Run code or tests on the old and new PHP |
| `composer` | Only for `dump-autoload` and inspecting; installs happen outside, in online mode |
| `rector` | Automated upgrades (`--dry-run` first) |
| `phpstan` | Static analysis |
| `psalm.phar` | Static analysis; `--taint-analysis` finds injection/XSS paths |
| `phpcs --standard=PHPCompatibility --runtime-set testVersion 8.4` | Version-incompatible code |
| `127.0.0.1` (MySQL 3306 / PostgreSQL 5432) | If the project has `pooch-db.conf`: an empty test database for this session only. Tests that need a database can run; it holds no real data. See "Running tests" |
| `rg`, `git` | Search, history, diffs |

## Running tests

- **Commands time out after about 2 minutes** and long output is cut off. Run the
  suite so that it stays short, and read the end:
  `vendor/bin/phpunit --stop-on-failure 2>&1 | tail -40`. For a large suite, run one
  file or folder at a time: `vendor/bin/phpunit tests/XTest.php`.
- **Database errors** (`Connection refused` on 127.0.0.1): the project has no
  `pooch-db.conf`, or it doesn't match the project's test settings (port, user,
  password, database name). Don't start databases, containers or services yourself,
  and don't edit the project's config to point elsewhere. Stop, and tell the user
  which host, port, user and database name the tests expect (read them from the
  config), so they can write `pooch-db.conf`. Never print passwords.
- A run that fails on setup for every test is one problem, not hundreds: fix or
  report that first, before reading individual failures.

## Workflow: one service (or one module of a large service) per session

1. **Inventory.** Read `composer.json`/`composer.lock`, the entry points, the
   config and how the service is run. Note the PHP version it runs on today.
   Write the findings to `UPGRADE_NOTES.md` (create it) under "Inventory".
2. **Security baseline.** Run `psalm.phar --taint-analysis` (create a minimal
   `psalm.xml` if none exists) and `phpcs --standard=PHPCompatibility`. If
   `composer-audit.txt` exists (produced in online mode), read it. List every
   finding in `UPGRADE_NOTES.md` under "Security findings". Do not fix anything yet.
3. **Characterization tests, on the old PHP.** Before changing code, pin down
   current behaviour: PHPUnit tests for the main paths and for every security
   finding's code path. Run them with the old PHP (`php5.6 vendor/bin/phpunit` or
   `php7.4 …`). They must pass on the old code. If PHPUnit is not installed, stop
   and ask for it to be added in online mode.
4. **Rector.** Write a `rector.php` that upgrades level by level toward PHP 8.4
   (`->withPhpSets(php84: true)` or stepwise sets from the old version). Run
   `rector process --dry-run`, review the diff, then apply. Commit-sized steps.
5. **Fix what remains.** Run `phpcs --standard=PHPCompatibility --runtime-set
   testVersion 8.4` and `phpstan analyse` (start at a low level). Fix the reports
   by hand, smallest change that is correct.
6. **Fix the security findings.** Prepared statements instead of string-built SQL,
   output escaping, `password_hash`/`password_verify` instead of md5/sha1,
   `random_bytes` instead of `rand`/`mt_rand` for secrets, no `eval`/`unserialize`
   on user input, `===` where loose comparison is exploitable. Re-run the taint
   analysis until it is clean or each remaining item is explained.
7. **Prove it.** The characterization tests pass on `php8.4`. Taint analysis,
   PHPCompatibility and PHPStan results are recorded in `UPGRADE_NOTES.md`.
8. **Summarize.** In `UPGRADE_NOTES.md`: what changed, what was verified and how,
   what was not verified, and any behaviour change that a person must accept.

## Rules

- Ask before deleting files, before changing public interfaces (URLs, request or
  response formats, database schema) and before touching anything outside `/work`.
- Keep behaviour identical unless the change fixes a listed security finding;
  then say so explicitly.
- Report test failures with their output. Do not weaken or delete a test to make
  it pass.
- Never put secrets from config files into notes, tests or commit messages.
