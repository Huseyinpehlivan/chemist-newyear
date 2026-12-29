# Security Policy / Güvenlik Politikası

## Security Controls Built Into `chemist-newyear`
- **30-Day Automatic Expiration:** Shared cards (`?k=<id>`) automatically expire after 30 days (`CARD_TTL_SECONDS = 2592000`) on read and via CLI-only `cleanup.php`.
- **Storage Isolation:** Supports `CHEMIST_DATA_DIR` or sibling `../chemist-newyear-data` outside the web document root, with `.htaccess` and `index.php` HTTP `403` defense-in-depth guards.
- **Zero Raw IP Logging:** Hourly rate-limiting (`15 cards/hour/IP`) uses a daily salted `SHA-256` digest; raw IP addresses are never written to disk.
- **Strict Headers & Input Validation:** Enforces `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: no-referrer`, Same-Origin `POST` checks, 4 KB JSON limit, and strict MP3 filename whitelisting.

## Reporting a Vulnerability
Please report security issues privately via GitHub Security Advisories on [`Huseyinpehlivan/chemist-newyear`](https://github.com/Huseyinpehlivan/chemist-newyear/security) rather than opening a public issue.
