<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 health endpoint (read-only, v0.2.0).
 * Reports application health and configuration state only — never
 * credentials. Auth/identity report as disabled/not_provisioned
 * until Erik configures them server-side.
 */
require_once __DIR__ . '/lib/db.php';

$manifestPath = __DIR__ . '/../node/manifest.json';
$manifest = null;
if (is_readable($manifestPath)) {
    $decoded = json_decode((string) file_get_contents($manifestPath), true);
    if (is_array($decoded)) {
        $manifest = $decoded;
    }
}
$config = axis09_config();
$identity = axis09_identity();

axis09_json([
    'node_id' => $manifest['node_id'] ?? 'CAPSULECRAFT-AXIS-09',
    'status' => $manifest !== null ? 'ok' : 'degraded',
    'node_status' => $manifest['status'] ?? 'scaffold',
    'version' => $manifest['version'] ?? '0.2.0',
    'checks' => [
        'manifest_readable' => $manifest !== null,
        'php_version' => PHP_VERSION,
        'database' => axis09_db() !== null ? 'configured' : 'not_configured',
        'persistent_identity' => $identity !== null ? 'provisioned' : 'not_provisioned',
        'authenticated_membership' => !empty($config['auth_enabled'])
            ? 'enabled' : 'disabled',
    ],
    'external_actions_enabled' => false,
    'physical_commands_enabled' => false,
    'automatic_deployment_enabled' => false,
    'timestamp_utc' => gmdate('Y-m-d\TH:i:s\Z'),
]);
