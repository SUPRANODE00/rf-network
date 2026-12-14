<?php
declare(strict_types=1);
/**
 * Example configuration — placeholders only, no real credentials.
 * On the server, copy to config.php (never committed), fill in the
 * real values there only, and keep it outside the public web root
 * where the host allows. See docs/v0.2.0-identity-membership-auth.md.
 */
return [
    'node_id' => 'CAPSULECRAFT-AXIS-09',
    'version' => '0.2.0',
    'status' => 'scaffold',
    'database' => [
        'driver' => 'mysql', // 'sqlite' is for local dev/testing only
        'host' => 'localhost',
        'name' => 'CHANGE_ME_DATABASE',
        'user' => 'CHANGE_ME_USER',
        'password' => 'CHANGE_ME_PASSWORD',
        'charset' => 'utf8mb4',
        'sqlite_path' => null,
    ],
    // Authenticated membership (v0.2.0) ships DISABLED. Enabling it
    // is Erik's explicit server-side decision after the migration,
    // admin bootstrap, and HTTPS are in place.
    'auth_enabled' => false,
    'registration_enabled' => false,
    // Path to the persistent identity file created by
    // scripts/provision-node-identity.php — outside the web root
    // and outside the repository.
    'node_identity_path' => null,
    // Fail-closed scaffold defaults.
    'external_actions_enabled' => false,
    'physical_commands_enabled' => false,
    'automatic_deployment_enabled' => false,
    'read_only_telemetry_by_default' => true,
];
