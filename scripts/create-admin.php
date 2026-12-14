<?php
declare(strict_types=1);
/**
 * Bootstrap / promote the first AXIS-09 admin member.
 *
 * CLI only, run server-side (Termux/SSH) after the v0.2.0 migration
 * and server-only config/config.php are in place:
 *   php scripts/create-admin.php <handle> <email>
 * Prompts for the password on stdin (never pass it as an argument —
 * argv is visible in shell history and process lists). There is no
 * default admin and no default password, by design.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}
require_once __DIR__ . '/../public/lib/db.php';

$handle = $argv[1] ?? null;
$email = $argv[2] ?? null;
if (!$handle || !$email
    || !preg_match('/^[A-Za-z0-9_.-]{3,64}$/', $handle)
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "usage: php scripts/create-admin.php <handle> <email>\n");
    exit(2);
}
$pdo = axis09_db();
if ($pdo === null) {
    fwrite(STDERR, "database not configured (server-only config/config.php)\n");
    exit(1);
}
fwrite(STDOUT, "Password (min 12 chars, input may echo in some terminals): ");
$password = trim((string) fgets(STDIN));
fwrite(STDOUT, "Repeat password: ");
$repeat = trim((string) fgets(STDIN));
if (strlen($password) < 12 || !hash_equals($password, $repeat)) {
    fwrite(STDERR, "password too short or mismatch\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('SELECT id FROM members WHERE handle = ?');
$stmt->execute([$handle]);
if ($stmt->fetch()) {
    $pdo->prepare(
        'UPDATE members SET email = ?, password_hash = ?,
         status = \'active\', role = \'admin\',
         consent_at = COALESCE(consent_at, CURRENT_TIMESTAMP)
         WHERE handle = ?')
        ->execute([$email, $hash, $handle]);
    echo "existing member promoted to active admin: $handle\n";
} else {
    $pdo->prepare(
        'INSERT INTO members (handle, email, password_hash, status, role, consent_at)
         VALUES (?, ?, ?, \'active\', \'admin\', CURRENT_TIMESTAMP)')
        ->execute([$handle, $email, $hash]);
    echo "admin created: $handle\n";
}
axis09_audit($pdo, $handle, 'member.admin_bootstrap', 'via create-admin.php');
echo "Next: set 'auth_enabled' => true in server-only config when ready.\n";
