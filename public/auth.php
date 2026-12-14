<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 membership auth API (v0.2.0 scaffold).
 *
 *   GET  auth.php?action=csrf      -> {csrf_token}
 *   POST auth.php?action=register  handle, email, password, consent=1
 *                                  (creates a PENDING member)
 *   POST auth.php?action=login     handle, password (active members)
 *   POST auth.php?action=logout
 *   GET  auth.php?action=me        -> current member or 401
 *
 * All actions refuse with 503 until auth is enabled server-side.
 * POSTs require the CSRF token (X-CSRF-Token header or csrf_token).
 */
require_once __DIR__ . '/lib/auth.php';

[$config, $pdo] = axis09_require_auth_enabled();
$action = $_GET['action'] ?? 'me';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($action === 'csrf' && $method === 'GET') {
    axis09_json(['csrf_token' => axis09_csrf_token()]);
    exit;
}

if ($action === 'me' && $method === 'GET') {
    $member = axis09_require_member($pdo);
    axis09_json(['member' => axis09_public_member($member)]);
    exit;
}

if ($method !== 'POST') {
    axis09_json(['error' => 'method_not_allowed'], 405);
    exit;
}
if (!axis09_csrf_ok()) {
    axis09_json(['error' => 'csrf_check_failed'], 403);
    exit;
}

if ($action === 'register') {
    if (empty($config['registration_enabled'])) {
        axis09_json(['error' => 'registration_not_enabled'], 503);
        exit;
    }
    $handle = trim((string) ($_POST['handle'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_.-]{3,64}$/', $handle)) {
        axis09_json(['error' => 'invalid_handle'], 422);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        axis09_json(['error' => 'invalid_email'], 422);
        exit;
    }
    if (strlen($password) < 12) {
        axis09_json(['error' => 'password_too_short', 'minimum_length' => 12], 422);
        exit;
    }
    if (($_POST['consent'] ?? '') !== '1') {
        axis09_json(['error' => 'consent_required'], 422);
        exit;
    }
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO members (handle, email, password_hash, status, role, consent_at)
             VALUES (?, ?, ?, \'pending\', \'member\', CURRENT_TIMESTAMP)');
        $stmt->execute([$handle, $email, password_hash($password, PASSWORD_DEFAULT)]);
    } catch (PDOException) {
        axis09_json(['error' => 'handle_or_email_taken'], 409);
        exit;
    }
    axis09_audit($pdo, $handle, 'member.registered', 'status=pending');
    axis09_json(['status' => 'pending',
        'detail' => 'Registration recorded. An admin must activate the membership before login.'], 201);
    exit;
}

if ($action === 'login') {
    $handle = trim((string) ($_POST['handle'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // Simple lockout: 5 failures for this handle in 15 minutes.
    try {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE handle = ? AND success = 0
               AND attempted_at > ' .
            ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
                ? "datetime('now', '-15 minutes')"
                : 'DATE_SUB(NOW(), INTERVAL 15 MINUTE)'));
        $stmt->execute([$handle]);
        if ((int) $stmt->fetchColumn() >= 5) {
            axis09_json(['error' => 'login_locked',
                'detail' => 'Too many failed attempts. Try again later.'], 429);
            exit;
        }
    } catch (PDOException) {
        // login_attempts table missing (pre-migration): continue, fail
        // closed on credentials below.
    }

    $stmt = $pdo->prepare(
        'SELECT id, handle, display_name, email, status, role, password_hash
         FROM members WHERE handle = ?');
    $stmt->execute([$handle]);
    $member = $stmt->fetch();
    $ok = $member
        && $member['status'] === 'active'
        && !empty($member['password_hash'])
        && password_verify($password, $member['password_hash']);

    try {
        $pdo->prepare('INSERT INTO login_attempts (handle, success) VALUES (?, ?)')
            ->execute([$handle, $ok ? 1 : 0]);
    } catch (PDOException) {
    }

    if (!$ok) {
        axis09_audit($pdo, $handle, 'member.login_failed');
        axis09_json(['error' => 'invalid_credentials_or_not_active'], 401);
        exit;
    }
    axis09_session_start();
    session_regenerate_id(true);
    $_SESSION['member_id'] = (int) $member['id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    try {
        $pdo->prepare('UPDATE members SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?')
            ->execute([(int) $member['id']]);
    } catch (PDOException) {
    }
    axis09_audit($pdo, $handle, 'member.login');
    axis09_json(['member' => axis09_public_member($member),
        'csrf_token' => $_SESSION['csrf_token']]);
    exit;
}

if ($action === 'logout') {
    axis09_session_start();
    $_SESSION = [];
    session_destroy();
    axis09_json(['status' => 'logged_out']);
    exit;
}

axis09_json(['error' => 'unknown_action'], 404);
