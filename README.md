# ATM Simulation

Small backend-only ATM simulation. It tracks cash inventory and dispenses $20 and $50 notes using valid combinations only.

## Requirements

- PHP 8.4
- Composer

## Install

```bash
composer install
```

## Run (CLI)

```bash
php bin/atm.php
```

## Tests

```bash
./vendor/bin/phpunit tests
```

## Libraries

- PHPUnit is used for minimal unit testing of the core ATM behavior.

## Project Structure

- `src/ATM.php` — core ATM logic
- `src/Exception/*` — domain exceptions
- `bin/atm.php` — CLI entrypoint
- `tests/ATMTest.php` — PHPUnit unit tests

## Design Notes

- Only $20 and $50 notes are supported, and I validate that up front.
- For dispensing I went with a simple greedy fallback: take as many $50s as possible, then back off until the remainder fits $20s.
- I thought about dynamic programming, but for two fixed denominations this is easier to read and still correct.
- Invalid amounts (like $30) fail early. Insufficient inventory is a separate error.
- I didn’t force a design pattern here because the problem is small and one focused class felt clearer.
