<?php
declare(strict_types=1);
/**
 * Provision the persistent CAPSULECRAFT-AXIS-09 instance identity.
 *
 * CLI only. Usage:
 *   php scripts/provision-node-identity.php /path/outside/webroot/axis09-identity.json
 *
 * Generates a UUIDv4 instance identity + SHA-256 fingerprint and
 * writes it once. Refuses to overwrite an existing identity: the
 * identity is persistent, so replacing it is a deliberate, manual
 * act (move the old file aside first, and record why). The file
 * contains no secrets, but keep it outside the web root and the
 * repository, then point 'node_identity_path' in the server-only
 * config/config.php at it.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}
$path = $argv[1] ?? null;
if (!$path) {
    fwrite(STDERR, "usage: php scripts/provision-node-identity.php <identity-file-path>\n");
    exit(2);
}
if (file_exists($path)) {
    fwrite(STDERR, "refusing to overwrite existing identity: $path\n");
    exit(1);
}
$bytes = random_bytes(16);
$bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40); // version 4
$bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80); // variant
$uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
$created = gmdate('Y-m-d\TH:i:s\Z');
$identity = [
    'node_id' => 'CAPSULECRAFT-AXIS-09',
    'instance_uuid' => $uuid,
    'created_at_utc' => $created,
    'fingerprint_sha256' => hash('sha256',
        'CAPSULECRAFT-AXIS-09|' . $uuid . '|' . $created),
];
$dir = dirname($path);
if (!is_dir($dir) && !mkdir($dir, 0700, true)) {
    fwrite(STDERR, "cannot create directory: $dir\n");
    exit(1);
}
if (file_put_contents($path,
        json_encode($identity, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL,
        LOCK_EX) === false) {
    fwrite(STDERR, "cannot write identity file: $path\n");
    exit(1);
}
chmod($path, 0600);
echo "identity provisioned: $path\n";
echo "instance_uuid: {$identity['instance_uuid']}\n";
echo "fingerprint_sha256: {$identity['fingerprint_sha256']}\n";
echo "Next: set 'node_identity_path' in server-only config/config.php\n";
