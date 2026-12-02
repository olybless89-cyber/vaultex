# Vaultex — Crypto Wallet

A rebranded rebuild (design + features) of a crypto wallet web app: registration with
6-digit passcode and recovery phrase, wallet dashboard, send / receive / swap, transaction
history, optional trading bots, live market prices, and an admin panel.

## Stack
- Plain PHP 8.3 + PDO (no framework)
- SQLite (default) — auto-migrates and seeds on first run
- Dockerised PHP-Apache for Render; also runs on cPanel/shared hosting

## Local run
```
php -S localhost:8000 -t public
```
Visit http://localhost:8000

## Admin
Seeded on first run (override with env vars):
- Email: `ADMIN_EMAIL` (default admin@vaultex.app)
- Password: `ADMIN_PASSWORD` (default ChangeMe!2026)
Admin login: `/admin/login`

## Deploy (Render, Docker)
Uses `Dockerfile`; SQLite persists on a disk mounted at `/var/data`.
Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` env vars.

## Re-brand
All brand strings and colours live in `inc/config.php` (`BRAND_*`, `COLOR_*`).

Powered by DWO.
