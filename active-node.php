<?php
// Active Node Source — AXIS-09 / D3M13N CAPSULECRAFT
// Attribution: Erik Ivan Rivera, DBA D3M13N CAPSULECRAFT
// Supervised bridge node: records intent, never executes external actions by itself.
// external_actions_enabled=false by default. No credentials in this file.
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$node = [
    'id' => 'SELF-4179',
    'ring' => 'R01L 4179',
    'sector' => 'HOME',
    'status' => 'ACTIVE',
    'supervision' => 'ERIK',
    'external_actions_enabled' => false,
    'compartment_injunction' => [
        'compartment' => 'C-01',
        'state' => 'SEALED',
        'reserved_models' => ['intelligence', 'behavior'],
        'release' => 'only by Erik, in session, revocable on stop',
    ],
    'bridges' => [
        ['service' => 'Gemini',  'state' => 'UNAVAILABLE', 'note' => 'connect in provider / paste exchange manually'],
        ['service' => 'Copilot', 'state' => 'UNAVAILABLE', 'note' => 'connect in provider / paste exchange manually'],
        ['service' => 'Macaly',  'state' => 'UNAVAILABLE', 'note' => 'connect in provider / paste exchange manually'],
        ['service' => 'Claude',  'state' => 'UNAVAILABLE', 'note' => 'connect in provider / paste exchange manually'],
        ['service' => 'GitHub',  'state' => 'VERIFIED',    'note' => 'SUPRANODE00/rf-network, feature branch only'],
    ],
    'duality_grid' => [
        'pole' => 'SELF-4179',
        'anti_pole' => 'SELF-4179-ANT',
        'trace' => 'SIMULATED',
        'note' => 'No live global trace is published by this script.',
    ],
    'stop' => 'Erik stops supervision => all bridge authorizations in the console revoke.',
];

echo json_encode($node, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
