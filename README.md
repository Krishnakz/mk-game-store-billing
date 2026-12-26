# MK Games Store — Billing, Orders & Invoice Management

A local PHP/MySQL administrative portfolio prototype for a small digital-games business, with a Bootstrap-based dashboard, billing ledger, customer order entry, date-based customer/order records, and invoice generation.

## Architecture
`Admin browser → PHP session / prepared MySQLi queries → MariaDB/MySQL tables → dashboard & invoices`. The schema contains `billingsystem`, `customersdate`, `orders`, `invoices`, and `users`. The dashboard aggregates order status, completed revenue, customer counts and recent activity through `dashboard_data.php`. `invoice.php` loads an order and guards against creating a duplicate invoice by checking its order ID.

## Reproduce locally (Windows/XAMPP)
1. Copy the repository into `C:\xampp\htdocs\mk-game-store-billing`; start Apache and MySQL.
2. Create a **new empty** database named `mkgamesstore` in phpMyAdmin, then import `mkgamesstore (1).sql`. It is a schema-only export with no account seed, personal records or bundled passwords. Never import into a live database without a backup.
3. Optionally import `demo-data.sql` into the new empty demonstration database; its names, games, orders and amounts are fictional.
4. From the repository directory run `C:\xampp\php\php.exe setup-admin.php` and enter a unique local demo email. The script generates a random local password and stores only its hash. Save the displayed password securely. The login uses password verification; old plaintext accounts must be rotated via the local CLI `setup-admin.php --reset` after backing up the appropriate database. No live database was touched by these repo edits.
5. Open `http://localhost/mk-game-store-billing/login.php`, sign in, view demo orders and totals, add a fictitious record, and create a single invoice; check a second invoice request for the same order is refused.
6. Check direct access to `display.php` / `dashboard_data.php` without a login is blocked.

## Verification scope and next steps
The schema has no real seed account; optional sample rows are synthetic. Local PHP/MySQL runtime verification is still required (the current editing environment does not have PHP/MariaDB). This is a prototype: before production use, implement CSRF protection for all state-changing operations, restrict database grants, validate and escape inputs consistently, remove GET-based deletions, and add integration tests for transaction consistency and invoice uniqueness. No live URL, sales claims, actual customer data, or verified production benchmarks are asserted.
