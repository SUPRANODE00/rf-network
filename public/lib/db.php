<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 configuration + database access (v0.2.0).
 *
 * Real configuration lives server-side in config/config.php (never
 * committed). Without it, everything fails closed: config returns
 * scaffold defaults with auth disabled, and db() returns null.
 * SQLite driver support exists for local development/testing only;
 * production is MySQL/MariaDB (IONOS).
 */

function axis09_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }
    $defaults = [
        'node_id' => 'CAPSULECRAFT-AXIS-09',
        'version' => '0.2.0',
        'status' => 'scaffold',
        'database' => ['driver' => 'mysql', 'host' => 'localhost',
            'name' => 'CHANGE_ME_DATABASE', 'user' => 'CHANGE_ME_USER',
            'password' => 'CHANGE_ME_PASSWORD', 'charset' => 'utf8mb4',
            'sqlite_path' => null],
        'auth_enabled' => false,
        'registration_enabled' => false,
        'node_identity_path' => null,
        'external_actions_enabled' => false,
        'physical_commands_enabled' => false,
        'automatic_deployment_enabled' => false,
        'read_only_telemetry_by_default' => true,
    ];
    $path = __DIR__ . '/../../config/config.php';
    if (is_readable($path)) {
        $loaded = require $path;
        if (is_array($loaded)) {
            $config = array_replace_recursive($defaults, $loaded);
            return $config;
        }
    }
    $config = $defaults;
    return $config;
}

function axis09_db_configured(array $config): bool
{
    $db = $config['database'] ?? [];
    if (($db['driver'] ?? 'mysql') === 'sqlite') {
        return !empty($db['sqlite_path']);
    }
    foreach (['name', 'user', 'password'] as $key) {
        if (empty($db[$key]) || str_starts_with((string) $db[$key], 'CHANGE_ME')) {
            return false;
        }
    }
    return true;
}

function axis09_db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    $config = axis09_config();
    if (!axis09_db_configured($config)) {
        $pdo = null;
        return $pdo;
    }
    $db = $config['database'];
    try {
        if (($db['driver'] ?? 'mysql') === 'sqlite') {
            $pdo = new PDO('sqlite:' . $db['sqlite_path']);
        } else {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s',
                $db['host'], $db['name'], $db['charset'] ?? 'utf8mb4');
            $pdo = new PDO($dsn, $db['user'], $db['password']);
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException) {
        $pdo = null; // fail closed; health.php reports not_configured
    }
    return $pdo;
}

function axis09_identity(): ?array
{
    $path = axis09_config()['node_identity_path'] ?? null;
    if (!$path || !is_readable($path)) {
        return null;
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    return is_array($decoded) ? $decoded : null;
}

function axis09_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
}

function axis09_audit(?PDO $pdo, string $actor, string $action, string $detail = ''): void
{
    if ($pdo === null) {
        return;
    }
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO audit_log (actor, action, detail) VALUES (?, ?, ?)');
        $stmt->execute([$actor, $action, $detail]);
    } catch (PDOException) {
        // Auditing must never break the request path.
    }
}
