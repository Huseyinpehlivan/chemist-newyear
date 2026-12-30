# Security Policy / Güvenlik Politikası

## 🇬🇧 Security Controls Built Into `pehlivancore-newyear`
- **30-Day Automatic Expiration:** Shared cards (`?k=<id>`) automatically expire after 30 days (`CARD_TTL_SECONDS = 2592000`) on read and via CLI-only `cleanup.php`.
- **Storage Isolation:** Supports `PEHLIVANCORE_DATA_DIR` or sibling `../pehlivancore-newyear-data` outside the web document root, with `.htaccess` and `index.php` HTTP `403` defense-in-depth guards.
- **Zero Raw IP Logging:** Hourly rate-limiting (`15 cards/hour/IP`) uses a daily salted `SHA-256` digest; raw IP addresses are never written to disk.
- **Strict Headers & Input Validation:** Enforces `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: no-referrer`, Same-Origin `POST` checks, 4 KB JSON limit, and strict MP3 filename whitelisting.

## 🇹🇷 `pehlivancore-newyear` İçindeki Güvenlik Kontrolleri
- **30 Gün Otomatik Süre:** Paylaşılan kartlar (`?k=<id>`) 30 gün sonra (`CARD_TTL_SECONDS = 2592000`) okunurken ve CLI-only `cleanup.php` ile otomatik olarak silinir.
- **Depolama İzolasyonu:** Web belge kökü dışında `PEHLIVANCORE_DATA_DIR` veya kardeş `../pehlivancore-newyear-data` dizinini destekler; `.htaccess` ve `index.php` HTTP `403` derinlemesine savunma korumaları içerir.
- **Sıfır Ham IP Kaydı:** Saatlik hız sınırlama (`15 kart/saat/IP`) günlük tuzlanmış `SHA-256` özeti kullanır; ham IP adresleri asla diske yazılmaz.
- **Sıkı Başlıklar & Girdi Doğrulama:** `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: no-referrer`, Same-Origin `POST` kontrolleri, 4 KB JSON limiti ve sıkı MP3 dosya adı beyaz listesi uygulanır.

## Reporting a Vulnerability / Güvenlik Açığı Bildirimi

Please report security issues privately via GitHub Security Advisories on [`Huseyinpehlivan/chemist-newyear`](https://github.com/Huseyinpehlivan/chemist-newyear/security) rather than opening a public issue.

Güvenlik sorunlarını lütfen genel bir issue açmak yerine GitHub Security Advisories üzerinden özel olarak bildirin: [`Huseyinpehlivan/chemist-newyear`](https://github.com/Huseyinpehlivan/chemist-newyear/security).
