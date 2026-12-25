<?php
declare(strict_types=1);

/**
 * MR PRO FIXER - FOXY CLOUD ADB
 * cPanel Shared Hosting Cron Job Script (no daemon / no VPS required).
 *
 * Recommended cPanel Cron Schedule (every 5 minutes):
 *   php -q /home/YOUR_USER/adb.mrprofixer12.com/cron.php
 *
 * Or via protected HTTPS curl (set cron_token in Admin -> System Settings):
 *   curl -sS "https://adb.mrprofixer12.com/api/v1/cron/run?token=YOUR_CRON_TOKEN" >/dev/null
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('CLI execution only. Use /api/v1/cron/run?token=... for HTTP cron.');
}

require_once __DIR__ . '/src/bootstrap.php';

use FoxyCloud\AdbService;
use FoxyCloud\AuditLogger;
use FoxyCloud\Database;
use FoxyCloud\DeviceService;
use FoxyCloud\DiagnosticsService;
use FoxyCloud\Env;
use FoxyCloud\GatewayClient;
use FoxyCloud\Settings;

if (!Env::isInstalled()) {
    fwrite(STDERR, "Platform not installed yet.\n");
    exit(1);
}

$db = Database::instance();
$audit = new AuditLogger($db);
$settings = new Settings($db);
$devices = new DeviceService($db, $audit, $settings);
$gateway = new GatewayClient($settings);
$adb = new AdbService($db, $audit, $settings, $gateway);
$diag = new DiagnosticsService($db, $settings, $audit);

$sweptOffline = $devices->sweepOfflineDevices();
$expiredAdb = $adb->expireSessions();
$prunedDiag = $diag->pruneOldDiagnostics();
$prunedRate = $db->query('DELETE FROM rate_limits WHERE window_start < ?', [time() - 3600])->rowCount();
$settings->set('last_cron_run_at', gmdate('Y-m-d H:i:s'));

echo json_encode([
    'ok' => true,
    'ran_at' => gmdate('c'),
    'swept_offline' => $sweptOffline,
    'expired_adb_sessions' => $expiredAdb,
    'pruned_diagnostics' => $prunedDiag,
    'pruned_rate_limits' => $prunedRate,
], JSON_PRETTY_PRINT) . "\n";
