<?php
// D3M13N Nexus Gateway — IONOS PHP/MySQL hosting
// Attribution: Erik Ivan Rivera, DBA D3M13N CAPSULECRAFT
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
header('Content-Type: application/json; charset=utf-8');

if ($path === '/' || $path === '/index.php') {
    echo json_encode([
        'service' => 'D3M13N Nexus Gateway',
        'domain'  => 'houstonsataniccouncil.com',
        'status'  => 'ok',
        'external_actions_enabled' => false,
        'routes'  => ['/health.php', '/api.php', '/dashboard.php', '/axis-09.php', '/divisions/division-01.php', '/divisions/division-02.php', '/divisions/division-03.php', '/divisions/division-04.php', '/divisions/division-05.php', '/divisions/division-06.php', '/divisions/division-07.php', '/divisions/division-08.php', '/divisions/division-09.php'],
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'not_found', 'path' => $path]);
