<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 membership authentication (v0.2.0 scaffold).
 *
 * Disabled by default: every endpoint refuses until Erik sets
 * 'auth_enabled' => true in the server-only config/config.php AND
 * the database is configured. Registration creates a *pending*
 * member; only active members can log in. Passwords are stored as
 * password_hash() output only. Sessions are PHP-native with
 * HttpOnly + SameSite=Lax cookies; mutations require a CSRF token.
 */
require_once __DIR__ . '/db.php';

function axis09_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $secure,
        'path' => '/',
    ]);
    session_start();
}

function axis09_csrf_token(): string
{
    axis09_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function axis09_csrf_ok(): bool
{
    axis09_session_start();
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    return is_string($sent) && $sent !== ''
        && hash_equals($_SESSION['csrf_token'] ?? '', $sent);
}

/** Returns [config, pdo] or emits a fail-closed JSON error and exits. */
function axis09_require_auth_enabled(): array
{
    $config = axis09_config();
    if (empty($config['auth_enabled'])) {
        axis09_json(['error' => 'auth_not_enabled',
            'detail' => 'Authenticated membership is disabled in server config.'], 503);
        exit;
    }
    $pdo = axis09_db();
    if ($pdo === null) {
        axis09_json(['error' => 'database_not_configured'], 503);
        exit;
    }
    return [$config, $pdo];
}

function axis09_current_member(PDO $pdo): ?array
{
    axis09_session_start();
    $id = $_SESSION['member_id'] ?? null;
    if (!$id) {
        return null;
    }
    $stmt = $pdo->prepare(
        'SELECT id, handle, display_name, email, status, role
         FROM members WHERE id = ?');
    $stmt->execute([(int) $id]);
    $member = $stmt->fetch();
    if (!$member || $member['status'] !== 'active') {
        return null;
    }
    return $member;
}

function axis09_require_member(PDO $pdo): array
{
    $member = axis09_current_member($pdo);
    if ($member === null) {
        axis09_json(['error' => 'not_authenticated'], 401);
        exit;
    }
    return $member;
}

function axis09_public_member(array $member): array
{
    return [
        'id' => (int) $member['id'],
        'handle' => $member['handle'],
        'display_name' => $member['display_name'],
        'status' => $member['status'],
        'role' => $member['role'] ?? 'member',
    ];
}
