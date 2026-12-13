<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 health endpoint (read-only).
 * Reports application health only. No database writes, no external
 * actions, no deployment. Database is reported as not_configured
 * until Erik configures it server-side (see docs/ionos-activation.md).
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$manifestPath = __DIR__ . '/../node/manifest.json';
$manifest = null;
if (is_readable($manifestPath)) {
    $decoded = json_decode((string) file_get_contents($manifestPath), true);
    if (is_array($decoded)) {
        $manifest = $decoded;
    }
}

echo json_encode([
    'node_id' => $manifest['node_id'] ?? 'CAPSULECRAFT-AXIS-09',
    'status' => $manifest !== null ? 'ok' : 'degraded',
    'node_status' => $manifest['status'] ?? 'scaffold',
    'version' => $manifest['version'] ?? '0.1.0',
    'checks' => [
        'manifest_readable' => $manifest !== null,
        'php_version' => PHP_VERSION,
        'database' => 'not_configured',
    ],
    'external_actions_enabled' => false,
    'physical_commands_enabled' => false,
    'automatic_deployment_enabled' => false,
    'timestamp_utc' => gmdate('Y-m-d\TH:i:s\Z'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
