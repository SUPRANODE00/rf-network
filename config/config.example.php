<?php
declare(strict_types=1);
/**
 * Example configuration — placeholders only, no real credentials.
 * On the server, copy to config.php (never committed), fill in the
 * real values there only, and keep it outside the public web root
 * where the host allows. See docs/ionos-activation.md.
 */
return [
    'node_id' => 'CAPSULECRAFT-AXIS-09',
    'version' => '0.1.0',
    'status' => 'scaffold',
    'database' => [
        'host' => 'localhost',
        'name' => 'CHANGE_ME_DATABASE',
        'user' => 'CHANGE_ME_USER',
        'password' => 'CHANGE_ME_PASSWORD',
        'charset' => 'utf8mb4',
    ],
    // Fail-closed scaffold defaults. Changing these is a supervised,
    // explicit decision by Erik — never a side effect of deployment.
    'external_actions_enabled' => false,
    'physical_commands_enabled' => false,
    'automatic_deployment_enabled' => false,
    'read_only_telemetry_by_default' => true,
];
