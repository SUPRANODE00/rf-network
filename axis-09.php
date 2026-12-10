<?php
// AXIS-09 Unified System — D3M13N CAPSULECRAFT
// Attribution: Erik Ivan Rivera, DBA D3M13N CAPSULECRAFT
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
$divisions = [];
for ($i = 1; $i <= 9; $i++) {
    $n = str_pad((string)$i, 2, '0', STR_PAD_LEFT);
    $divisions[] = ['id' => 'DIV-' . $n, 'name' => 'Division ' . $n, 'sector' => $i, 'status' => 'ACTIVE', 'url' => '/divisions/division-' . $n . '.php'];
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>AXIS-09 Unified System | D3M13N CAPSULECRAFT</title></head>
<body>
<h1>AXIS-09 Unified System</h1>
<p>Domain: houstonsataniccouncil.com &middot; Status: ACTIVE &middot; external_actions_enabled = false</p>
<p>Nine active divisions, one unified axis. Division names are placeholders until Erik renames them.</p>
<ul>
<?php foreach ($divisions as $d): ?>
  <li><a href="<?= htmlspecialchars($d['url']) ?>"><?= htmlspecialchars($d['id']) ?> — <?= htmlspecialchars($d['name']) ?></a>
  &middot; Sector <?= (int)$d['sector'] ?> &middot; <?= htmlspecialchars($d['status']) ?></li>
<?php endforeach; ?>
</ul>
<p><a href="/health.php">Health</a> &middot; <a href="/index.php">Gateway</a></p>
</body></html>
