<?php
declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';
$person = require_login();
$error = '';
$rows = [];
try {
    $query = db()->prepare('SELECT filename, label, confidence, model_version, created_at FROM model_results WHERE user_id = ? ORDER BY id DESC LIMIT 100');
    $query->execute([(int) $person['id']]);
    $rows = $query->fetchAll();
} catch (Throwable $exception) {
    $error = 'Prediction history is unavailable. Start MySQL and visit the local setup page.';
}
head('History');
?>
<div class="kicker">Account / Research history</div>
<h1>Your MRI analysis history</h1>
<p class="lead">Signed in as <strong><?= e($person['name']) ?></strong>. Only your own past predictions are shown. Uploaded images are not saved.</p>
<?php if ($error): ?>
<div class="notice err"><?= e($error) ?> <a href="setup.php">Open setup →</a></div>
<?php elseif (!$rows): ?>
<div class="box"><h2>No predictions yet</h2><p>Go to the <a href="scan.php">MRI scanner</a>, upload a de-identified sample and click Run classifier.</p></div>
<?php else: ?>
<div class="box scroll"><table>
<thead><tr><th>Time</th><th>File</th><th>Predicted label</th><th>Model</th><th>Score</th></tr></thead>
<tbody><?php foreach ($rows as $row): ?>
<tr>
  <td><?= e((string) $row['created_at']) ?></td>
  <td><?= e((string) $row['filename']) ?></td>
  <td><?= e((string) $row['label']) ?></td>
  <td><?= e((string) $row['model_version']) ?></td>
  <td><?= number_format(((float) $row['confidence']) * 100, 1) ?>%</td>
</tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
<p class="muted">Research only · The displayed score is not a medical probability or diagnostic conclusion.</p>
<?php foot(); ?>
