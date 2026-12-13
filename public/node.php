<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 node discovery endpoint (read-only).
 * The repository-as-a-node reports its identity, capabilities,
 * operational health, version, and synchronization status.
 * v0.1.0 is a local scaffold: nothing here performs external
 * actions, physical commands, or automatic deployment.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$manifestPath = __DIR__ . '/../node/manifest.json';
$manifest = [];
if (is_readable($manifestPath)) {
    $decoded = json_decode((string) file_get_contents($manifestPath), true);
    if (is_array($decoded)) {
        $manifest = $decoded;
    }
}

echo json_encode([
    'node_id' => $manifest['node_id'] ?? 'CAPSULECRAFT-AXIS-09',
    'name' => $manifest['name'] ?? 'D3M13N CAPSULECRAFT — AXIS-09 Repository Node',
    'organization' => $manifest['organization'] ?? 'SUPRANODE00',
    'repository' => $manifest['repository'] ?? 'rf-network',
    'version' => $manifest['version'] ?? '0.1.0',
    'status' => $manifest['status'] ?? 'scaffold',
    'operational_principle' => $manifest['operational_principle']
        ?? 'Read-only telemetry by default',
    'architecture' => $manifest['architecture'] ?? ['PHP', 'MySQL', 'JavaScript'],
    'branches' => $manifest['branches'] ?? [
        'primary' => 'main',
        'integration' => 'develop',
        'implementation' => 'feature/capsulecraft-axis09',
    ],
    'capabilities' => $manifest['capabilities'] ?? [],
    'endpoints' => $manifest['endpoints'] ?? [],
    'synchronization' => $manifest['synchronization'] ?? [
        'status' => 'local-only',
        'monitored_sync_enabled' => false,
    ],
    'external_actions_enabled' => false,
    'physical_commands_enabled' => false,
    'automatic_deployment_enabled' => false,
    'next_milestone' => $manifest['next_milestone'] ?? null,
    'governing_principle' => $manifest['governing_principle'] ?? null,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
