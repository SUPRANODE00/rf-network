<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 node discovery endpoint (read-only, v0.2.0).
 * Reports identity — including the persistent instance identity once
 * provisioned server-side — capabilities, version, and sync status.
 * Nothing here performs external actions or deployment.
 */
require_once __DIR__ . '/lib/db.php';

$manifestPath = __DIR__ . '/../node/manifest.json';
$manifest = [];
if (is_readable($manifestPath)) {
    $decoded = json_decode((string) file_get_contents($manifestPath), true);
    if (is_array($decoded)) {
        $manifest = $decoded;
    }
}
$identity = axis09_identity();

axis09_json([
    'node_id' => $manifest['node_id'] ?? 'CAPSULECRAFT-AXIS-09',
    'name' => $manifest['name'] ?? 'D3M13N CAPSULECRAFT — AXIS-09 Repository Node',
    'organization' => $manifest['organization'] ?? 'SUPRANODE00',
    'repository' => $manifest['repository'] ?? 'rf-network',
    'version' => $manifest['version'] ?? '0.2.0',
    'status' => $manifest['status'] ?? 'scaffold',
    'persistent_identity' => $identity !== null ? [
        'status' => 'provisioned',
        'instance_uuid' => $identity['instance_uuid'] ?? null,
        'fingerprint_sha256' => $identity['fingerprint_sha256'] ?? null,
        'provisioned_at_utc' => $identity['created_at_utc'] ?? null,
    ] : [
        'status' => 'not_provisioned',
        'detail' => 'Run scripts/provision-node-identity.php server-side.',
    ],
    'operational_principle' => $manifest['operational_principle']
        ?? 'Read-only telemetry by default',
    'architecture' => $manifest['architecture'] ?? ['PHP', 'MySQL', 'JavaScript'],
    'branches' => $manifest['branches'] ?? [],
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
]);
