<?php
declare(strict_types=1);
/** CAPSULECRAFT-AXIS-09 local node dashboard (read-only scaffold). */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CAPSULECRAFT-AXIS-09 — Repository Node</title>
<style>
  body { background:#0b0b10; color:#e8e4d8; font-family:system-ui,sans-serif;
         margin:0; padding:2rem 1rem; }
  main { max-width:44rem; margin:0 auto; }
  h1 { color:#d4af37; letter-spacing:.04em; }
  .card { border:1px solid #333; border-radius:.75rem; padding:1rem 1.25rem;
          margin:1rem 0; background:#12121a; }
  code, pre { color:#7fd4c1; }
  pre { overflow-x:auto; white-space:pre-wrap; }
  .muted { color:#9a958a; }
</style>
</head>
<body>
<main>
  <h1>D3M13N 𖤐 CAPSULECRAFT</h1>
  <p><strong>CAPSULECRAFT-AXIS-09</strong> — repository-as-a-node,
     SUPRANODE00/rf-network, AXIS-09 v0.1.0 (scaffold).</p>
  <p class="muted">Read-only telemetry by default.
     external_actions_enabled=false · physical_commands_enabled=false ·
     automatic_deployment_enabled=false</p>
  <div class="card">
    <h2>Health</h2>
    <pre id="health">loading…</pre>
  </div>
  <div class="card">
    <h2>Node identity</h2>
    <pre id="node">loading…</pre>
  </div>
  <p class="muted">THE REPOSITORY IS THE BLUEPRINT. THE NODE IS ITS
     OPERATIONAL IDENTITY. THE NETWORK IS THE CONTINUITY BETWEEN NODES.</p>
  <p class="muted">NOCTURNAL • INFERNAL • ETERNAL</p>
</main>
<script src="assets/axis09.js" defer></script>
</body>
</html>
