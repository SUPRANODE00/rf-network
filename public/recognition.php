<?php
declare(strict_types=1);
/**
 * CAPSULECRAFT-AXIS-09 authenticated recognition (v0.2.0 scaffold).
 *
 *   GET  recognition.php                 -> your recognition events
 *   GET  recognition.php?member_id=N     -> admin only
 *   POST recognition.php                 -> admin only, CSRF required
 *        member_id, kind, detail         grants + audits the event
 *
 * Recognition is granted by a person (an admin), recorded with
 * granted_by, and never auto-granted. Refuses until auth is enabled.
 */
require_once __DIR__ . '/lib/auth.php';

[, $pdo] = axis09_require_auth_enabled();
$member = axis09_require_member($pdo);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$isAdmin = ($member['role'] ?? 'member') === 'admin';

if ($method === 'GET') {
    $targetId = (int) $member['id'];
    if (isset($_GET['member_id'])) {
        if (!$isAdmin) {
            axis09_json(['error' => 'admin_required'], 403);
            exit;
        }
        $targetId = (int) $_GET['member_id'];
    }
    $stmt = $pdo->prepare(
        'SELECT id, kind, detail, granted_by, created_at
         FROM recognition_events WHERE member_id = ?
         ORDER BY created_at DESC, id DESC');
    $stmt->execute([$targetId]);
    axis09_json(['member_id' => $targetId, 'recognition' => $stmt->fetchAll()]);
    exit;
}

if ($method === 'POST') {
    if (!$isAdmin) {
        axis09_json(['error' => 'admin_required'], 403);
        exit;
    }
    if (!axis09_csrf_ok()) {
        axis09_json(['error' => 'csrf_check_failed'], 403);
        exit;
    }
    $targetId = (int) ($_POST['member_id'] ?? 0);
    $kind = trim((string) ($_POST['kind'] ?? ''));
    $detail = trim((string) ($_POST['detail'] ?? ''));
    if ($targetId <= 0 || $kind === '' || strlen($kind) > 64) {
        axis09_json(['error' => 'invalid_recognition'], 422);
        exit;
    }
    $stmt = $pdo->prepare('SELECT handle, status FROM members WHERE id = ?');
    $stmt->execute([$targetId]);
    $target = $stmt->fetch();
    if (!$target) {
        axis09_json(['error' => 'member_not_found'], 404);
        exit;
    }
    $pdo->prepare(
        'INSERT INTO recognition_events (member_id, kind, detail, granted_by)
         VALUES (?, ?, ?, ?)')
        ->execute([$targetId, $kind, $detail, $member['handle']]);
    axis09_audit($pdo, $member['handle'], 'recognition.granted',
        $target['handle'] . ':' . $kind);
    axis09_json(['status' => 'granted', 'member_id' => $targetId,
        'kind' => $kind, 'granted_by' => $member['handle']], 201);
    exit;
}

axis09_json(['error' => 'method_not_allowed'], 405);
