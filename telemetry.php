<?php
// Supervised Local-Only Telemetry Scaffold — AXIS-09 / D3M13N CAPSULECRAFT
// Attribution: Erik Ivan Rivera, DBA D3M13N CAPSULECRAFT
// Local-only: binds to localhost intent, consent-first, supervised by Erik.
// No external transmission. external_actions_enabled=false. No credentials.
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remote, ['127.0.0.1', '::1'], true);

if (!$isLocal) {
    http_response_code(403);
    echo json_encode([
        'service' => 'supervised-local-only-telemetry',
        'status' => 'forbidden',
        'reason' => 'local_only',
        'external_actions_enabled' => false,
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

echo json_encode([
    'service' => 'supervised-local-only-telemetry',
    'status' => 'ok',
    'supervision' => 'ERIK',
    'consent_required' => true,
    'node' => 'SELF-4179',
    'ring' => 'R01L 4179',
    'baselines' => ['resting_hr_bpm' => 62, 'baseline_rmssd_ms' => 45],
    'frame' => null,
    'note' => 'Scaffold only. No telemetry frame is shown or stored without Erik consent in session; withdrawing consent purges it.',
    'external_actions_enabled' => false,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
