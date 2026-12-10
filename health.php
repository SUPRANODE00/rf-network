<?php
// Health endpoints. Never output credentials, tokens, or connection strings.
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$check = $_GET['check'] ?? 'php';

if ($check === 'db' || $check === 'tables') {
    $config = __DIR__ . '/config.php';
    if (!is_file($config)) {
        http_response_code(503);
        echo json_encode(['status' => 'unavailable', 'check' => $check, 'reason' => 'config.php not present on server']);
        exit;
    }
    require $config;
    try {
        $pdo = db();
        if ($check === 'db') {
            $pdo->query('SELECT 1');
            echo json_encode(['status' => 'ok', 'check' => 'db', 'time' => gmdate('c')]);
            exit;
        }
        $tables = [];
        foreach (['compartments', 'events', 'telemetry'] as $t) {
            $stmt = $pdo->prepare('SELECT COUNT(*) AS c FROM ' . $t);
            $stmt->execute();
            $tables[$t] = (int)$stmt->fetch()['c'];
        }
        echo json_encode(['status' => 'ok', 'check' => 'tables', 'tables' => $tables, 'time' => gmdate('c')]);
        exit;
    } catch (Throwable $e) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'check' => $check]);
        exit;
    }
}

echo json_encode([
    'service' => 'D3M13N Nexus Gateway',
    'domain'  => 'houstonsataniccouncil.com',
    'status'  => 'ok',
    'check'   => 'php',
    'time'    => gmdate('c'),
]);
