<?php
session_start();

// WICHTIG: Ändere dieses Passwort vor dem Upload!
$ADMIN_PASSWORD = 'eaSAz24hXwkpJAx9';

$csvFile = __DIR__ . '/data/subscribers.csv';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /admin/subscribers.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (hash_equals($ADMIN_PASSWORD, $_POST['password'])) {
        $_SESSION['hitzen_admin'] = true;
        header('Location: /admin/subscribers.php');
        exit;
    } else {
        $error = 'Falsches Passwort.';
    }
}

$isAuthed = !empty($_SESSION['hitzen_admin']);

// CSV Download
if ($isAuthed && isset($_GET['export']) && file_exists($csvFile)) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="hitzen-audio-subscribers.csv"');
    echo "Datum,Email\n";
    readfile($csvFile);
    exit;
}

$rows = [];
if ($isAuthed && file_exists($csvFile)) {
    $lines = file($csvFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach (array_reverse($lines) as $line) {
        $parts = explode(',', $line, 2);
        if (count($parts) === 2) {
            $rows[] = ['date' => $parts[0], 'email' => $parts[1]];
        }
    }
}
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>HITZEN audio – Newsletter Abonnenten</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, sans-serif; background: #0f1012; color: #f5f4f0; margin: 0; padding: 2rem; }
    .box { max-width: 760px; margin: 2rem auto; background: #181a1f; border: 1px solid rgba(245,244,240,0.12); border-radius: 16px; padding: 2rem; }
    h1 { margin-top: 0; font-size: 1.5rem; }
    .bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; }
    .btn { display: inline-block; padding: 0.55rem 1.1rem; border-radius: 999px; border: none; font-weight: 600; text-decoration: none; cursor: pointer; font-size: 0.88rem; }
    .btn-pink { background: #ffc3cf; color: #111215; }
    .btn-blue { background: #354dc9; color: #fff; }
    .btn-outline { background: transparent; border: 1px solid rgba(245,244,240,0.25); color: #f5f4f0; }
    input[type="password"] { padding: 0.7rem 1rem; border-radius: 8px; border: 1px solid rgba(245,244,240,0.2); background: #121318; color: #fff; width: 260px; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid rgba(245,244,240,0.1); font-size: 0.92rem; }
    th { color: #ffc3cf; }
    .err { color: #ff8a9e; margin-top: 0.75rem; }
  </style>
</head>
<body>
  <div class="box">
    <?php if (!$isAuthed): ?>
      <h1>HITZEN audio Admin – Login</h1>
      <form method="post" style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;">
        <input type="password" name="password" placeholder="Admin-Passwort" required autofocus />
        <button type="submit" class="btn btn-pink">Anmelden</button>
      </form>
      <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php else: ?>
      <div class="bar">
        <h1>Newsletter-Abonnenten (<?= count($rows) ?>)</h1>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
          <a href="/admin/subscribers.php?export=1" class="btn btn-blue">CSV herunterladen</a>
          <a href="/admin/editor/" class="btn btn-outline">Blog-Editor</a>
          <a href="/admin/subscribers.php?logout=1" class="btn btn-outline">Logout</a>
        </div>
      </div>
      <?php if (empty($rows)): ?>
        <p style="color:#a3a7b3;">Noch keine Abonnenten eingetragen.</p>
      <?php else: ?>
        <table>
          <thead><tr><th>Datum</th><th>E-Mail</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['date']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
