# 🧪 Pehlivancore New Year — 3D ASCII Kimya Yılbaşı Kartı / 3D ASCII Pehlivancore New Year Card

[![License: MIT](https://img.shields.io/badge/License-MIT-f59e0b.svg)](LICENSE.md)
[![WebGL2](https://img.shields.io/badge/Engine-WebGL2%20GLSL%20ES%203.00-22c55e.svg)](#)
[![PHP 8+](https://img.shields.io/badge/Backend-PHP%208%2B%20%2830--Day%20Link%29-3b82f6.svg)](#)
[![Lang: TR | EN](https://img.shields.io/badge/i18n-TR%20%7C%20EN-a855f7.svg)](#)

> **🇹🇷 Türkçe:** Sinematik **kırmızı damla kamera takibiyle** başlayan, boş bir 3D ASCII erlene sırayla **1 kat kırmızı / 1 kat yeşil** kimyasal damlatıp ağzına kadar dolduran; dolunca çevresini **ilerleyen sarı + beyaz/sarı yanıp sönen** yeni yıl ışıklarıyla saran, sağında-solunda **havai fişekler** patlatıp önüne **5 belirgin hediye kutusu** dizen ve sonunda **beyaz önlüklü kimyagerin** gelip cebinden çıkardığı **mektupla** kişisel mesajınızı hem yanda hem alt panelde gösteren, **1 ay (30 gün) geçerli link & karekod** destekli 3D ASCII yeni yıl tebrik kartı.
>
> **🇬🇧 English:** An interactive WebGL2 **3D ASCII Pehlivancore New Year Greeting Card (`pehlivancore-newyear`)** that opens with a **cinematic macro red-drop camera tracking transition**, fills an Erlenmeyer flask up to the neck with **alternating ruby-red and emerald-green chemical layers**, ignites a **progressive golden-yellow & white blinking contour + garland**, bursts **ASCII fireworks** on both sides, drops **5 bold 3D gift boxes** in front, and brings in a **white-lab-coated chemist** who pulls out a glowing **letter** revealing your personalized message — complete with **1-month (30-day) expiring short links**, **offline zero-dependency QR code generation**, and **TR/EN** support.

---

## 🖼️ Önizleme / Visual Preview

### 1. Canlı Sahne & Özelleştirme Stüdyosu / Live 3D ASCII Studio
![Pehlivancore New Year 3D ASCII Card Preview](docs/preview-tr.png)

### 2. Sinematik "Kırmızı Damla" Kamera Geçişi / Cinematic Red-Drop Camera Transition
![Cinematic Red-Drop Transition](docs/cinematic-drop.png)

### 3. 1 Aylık (30 Gün) Paylaşım Linki & Karekod (EN) / 30-Day Share Link & QR Modal
![30-Day Link and QR Modal](docs/preview-qr-en.png)

---

## 🇹🇷 Özellikler ve Sahne Akışı (0.0s → 21.3s)

1. **🎬 Sinematik Kırmızı Damla Açılışı (`0.0s – 2.65s`):** Makro yakın çekimde pipet ucunda yakut kırmızısı 3D ASCII damla büyür ve kopar; kamera düşen damlayla birlikte erlenin dar boğazından içeri dalar, tabana çarptığı an kırmızı taç sıçraması ve şok dalgasıyla geniş açıya geçer.
2. **🧪 1 Kat Kırmızı / 1 Kat Yeşil Dolum (`2.65s – 9.5s`):** Erlene sırayla kırmızı ve yeşil damlalar düşerek yüzey dalgalanmasıyla ağzına (boğazına) kadar 6 net katman halinde dolar.
3. **✨ İlerleyen Sarı & Beyaz-Sarı Yanıp Sönen Çevre (`9.5s – 12.1s`):** Erlen dolduğu anda beyaz/cam dış çizgi kaybolur; erlenin tüm dış çevresi ve helisel zinciri aşağıdan yukarıya **ilerleyen parlak sarı** renge dönüşür ve üzerinde **beyaz ile sarı ışıklar yanıp söner**.
4. **🎆 Sağ-Sol Havai Fişekler & 5 Belirgin Hediye Kutusu (`12.1s – 15.1s`):** Erlenin sağında ve solunda renkli 3D ASCII havai fişekler patlar; önüne kalın kurdeleli ve fiyonklu **5 büyük hediye paketi** iner.
5. **🥼 Beyaz Önlüklü Kimyager & Mektup (`15.1s – 17.7s`):** Sağdan beyaz laboratuvar önlüklü, koruyucu gözlüklü karakter yürüyerek gelir ve cebinden parlayan mühürlü bir **mektup zarfı (`✉`)** çıkarır.
6. **✉️ Yanda & Alt Panelde Mesajın Belirmesi (`17.7s – 21.3s`):** Zarf açılır; hem kimyagerin hemen yanında konuşma/mektup balonu belirir hem de alt panelde yazdığınız tebrik mesajı, alıcı ismi ve imzanız açılır (**✉️ Mektup Mesajı** veya **💻 Lab Kodu + Mesaj** modu seçilebilir).
7. **🔗 1 Ay (30 Gün) Geçerli Kısa Link & Saf JS Karekod:** `POST api.php` ile üretilen `?k=<12-karakter-id>` linkleri tam **30 gün (1 ay)** geçerlidir; süre dolduğunda otomatik temizlenir (`cleanup.php`). Dış API kullanmadan tarayıcıda ISO/IEC 18004 karekod üretir, tek dosya çevrimdışı `.html` veya `1080×1920` `.png` indirir.

---

## 🇬🇧 Key Features & Architecture

- **9-Pass WebGL2 GLSL ES 3.00 ASCII Shader Engine:** Real-time 512² shadow mapping, 3D point-cloud rasterization (`360×432`), sub-cell luminance/zone matching into `90×72` JetBrains Mono ASCII cells, 240 dynamic white/gold blinking point lights, instanced Turkish/English display glyphs, and 4-stage HDR Gaussian bloom (`1080×1920`).
- **1-Month (30-Day) Hardened PHP Share Backend (`api.php`, `storage.php`, `cleanup.php`):**
  - `CARD_TTL_SECONDS = 30 * 86400` (auto-expires after 30 days).
  - Stores data outside web root when `PEHLIVANCORE_DATA_DIR` or `../pehlivancore-newyear-data` is available (plus `.htaccess` + `index.php` `403` guards).
  - Privacy-first rate limiting (`sha256(ip|date|dir)`, 15 cards/hour/IP — raw IPs are never stored), 4 KB payload cap, Same-Origin check, 5,000-card disk quota, and strict `Content-Security-Policy`.
- **Zero External Dependencies:** Offline Reed-Solomon QR generator (`v1..v10`, EC Level M), self-contained single-file `.html` export with embedded audio (`carol.mp3` default + optional `mp3/1.mp3..11.mp3`), and bilingual UI (`?lang=tr` / `?lang=en`).

---

## 🚀 Hızlı Kurulum / Quick Start

```bash
# Yerel PHP geliştirme sunucusu / Local PHP built-in server (PHP 8.0+)
php -S 127.0.0.1:2028

# Tarayıcıda aç / Open in browser:
# Türkçe:  http://127.0.0.1:2028/
# English: http://127.0.0.1:2028/?lang=en
```

### Sunucu Cron Temizliği / Production Cron Cleanup (30-Day TTL)

```cron
40 3 * * * /usr/bin/php /path/to/pehlivancore-newyear/cleanup.php >> /var/log/pehlivancore-newyear-cleanup.log 2>&1
```

---

## 📜 Lisans / License

Tüm kaynak kodları **MIT Lisansı** altındadır (`SPDX-License-Identifier: MIT`). Detaylar için [`LICENSE`](LICENSE), [`LICENSE.md`](LICENSE.md) ve üçüncü taraf bildirimleri için [`NOTICE`](NOTICE) dosyalarına bakabilirsiniz.

Copyright © 2026 **Hüseyin Pehlivan** ([@Huseyinpehlivan](https://github.com/Huseyinpehlivan))
