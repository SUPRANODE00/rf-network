<?php
// AXIS-09 Division 08: Capsule Governance — active division page
// Attribution: Erik Ivan Rivera, DBA D3M13N CAPSULECRAFT
// Isolated on feature/ionos-php-platform until validation and Erik's merge approval.
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
$division = ['id' => 'DIV-08', 'name' => 'Capsule Governance', 'mandate' => 'policies, access, audit and credential control', 'sector' => 8, 'status' => 'ACTIVE'];
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($division['id']) ?> — <?= htmlspecialchars($division['name']) ?> | AXIS-09</title></head>
<body>
<h1><?= htmlspecialchars($division['id']) ?> — <?= htmlspecialchars($division['name']) ?></h1>
<p>Sector <?= (int)$division['sector'] ?> of 9 &middot; Status: <?= htmlspecialchars($division['status']) ?></p>
<p>Mandate: <?= htmlspecialchars($division['mandate']) ?>.</p>
<p><a href="/axis-09.php">Back to AXIS-09</a> &middot; <a href="/health.php">Health</a></p>
</body></html>
