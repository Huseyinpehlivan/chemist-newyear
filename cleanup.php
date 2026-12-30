<?php
declare(strict_types=1);

/**
 * Pehlivancore New Year — 3D ASCII Greeting Card
 * 30-Day (1 Month) Expiration Cleanup Cron (CLI-ONLY) (cleanup.php)
 *
 * SPDX-License-Identifier: MIT
 * @author    Hüseyin Pehlivan (Huseyinpehlivan) <https://www.huseyinpehlivan.com>
 * @copyright Copyright (c) 2026 Hüseyin Pehlivan
 * @license   MIT License (see LICENSE and LICENSE.md)
 *
 * Direct HTTP access is strictly forbidden (HTTP 403).
 * Example cron (daily at 03:40):
 *   40 3 * * * /usr/bin/php /path/to/pehlivancore-newyear/cleanup.php >> /var/log/pehlivancore-newyear-cleanup.log 2>&1
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/storage.php';

$stats = cleanup_expired_files();
$ts = date('Y-m-d H:i:s');
echo "[{$ts}] pehlivancore-newyear cleanup: deleted_cards={$stats['deleted_cards']} active_cards={$stats['active_cards']} deleted_rates={$stats['deleted_rates']}\n";
