<?php
declare(strict_types=1);
require __DIR__ . '/src/bootstrap.php';

// Installation is only available from the same computer, never remotely.
$client = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($client, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Local installation only.');
}
header('Cache-Control: no-store');

function diagnostics(): array
{
    $status = [
        'PHP version (8.1+)' => version_compare(PHP_VERSION, '8.1.0', '>='),
        'MySQL PDO driver (pdo_mysql)' => extension_loaded('pdo_mysql'),
        'PHP cURL extension (for AI requests)' => extension_loaded('curl'),
    ];
    try {
        db()->query('SELECT 1');
        $status['MySQL database connected'] = true;
        foreach (['users', 'model_results', 'samples'] as $table) {
            $stmt = db()->query('SHOW TABLES LIKE ' . db()->quote($table));
            $status['Database table: ' . $table] = (bool) $stmt->fetchColumn();
        }
    } catch (Throwable $error) {
        $status['MySQL database connected'] = false;
        foreach (['users', 'model_results', 'samples'] as $table) {
            $status['Database table: ' . $table] = false;
        }
    }
    return $status;
}

$message = '';
$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (!extension_loaded('pdo_mysql')) {
            throw new RuntimeException('Enable pdo_mysql in XAMPP PHP first.');
        }
        // This installer executes only the fixed SQL file bundled with the project.
        // The schema has no destructive DROP or DELETE statements.
        $sql = file_get_contents(__DIR__ . '/database.sql');
        if ($sql === false) {
            throw new RuntimeException('database.sql is missing.');
        }
        $sql = preg_replace('/^\s*--[^\r\n]*/m', '', $sql);
        $conn = db_server();
        foreach (explode(';', $sql) as $statement) {
            if (trim($statement) !== '') {
                $conn->exec($statement);
            }
        }
        $message = 'Database is ready! You can now register and sign in.';
    } catch (Throwable $error) {
        error_log('NeuroLink setup failed: ' . $error->getMessage());
        $errorMessage = 'Database setup failed. Start MySQL in XAMPP, then check the database username, password and MySQL port. If you use a non-default configuration, import database.sql in phpMyAdmin.';
    }
}

$statuses = diagnostics();
$config = db_settings();
$allTables = ($statuses['Database table: users'] && $statuses['Database table: model_results']);

// Checking the model service is optional; no user data is sent.
$modelOnline = false;
$modelReady = false;
if (extension_loaded('curl')) {
    $handle = curl_init('http://127.0.0.1:5000/health');
    curl_setopt_array($handle, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 1, CURLOPT_TIMEOUT => 2]);
    $response = curl_exec($handle);
    if ($response !== false && curl_getinfo($handle, CURLINFO_HTTP_CODE) === 200) {
        $health = json_decode($response, true);
        $modelOnline = is_array($health);
        $modelReady = $health['model_loaded'] ?? false;
    }
    curl_close($handle);
}
head('Local setup');
?>
<div class="kicker">Local setup / XAMPP</div>
<h1>NeuroLink AI setup</h1>
<p class="lead">Use this page to initialize MySQL for registration, login and prediction history. It works only on your own computer.</p>
<?php if ($message): ?><div class="notice" role="status"><?= e($message) ?></div><?php endif; ?>
<?php if ($errorMessage): ?><div class="notice err" role="alert"><?= e($errorMessage) ?></div><?php endif; ?>
<div class="split">
  <section class="box">
    <h2>Database connection</h2>
    <p>Database name: <code><?= e($config['name']) ?></code><br>MySQL host: <code><?= e($config['host']) ?>:<?= e($config['port']) ?></code></p>
    <table>
      <?php foreach ($statuses as $name => $good): ?>
      <tr><td><?= e($name) ?></td><td><strong class="<?= $good ? 'ok' : 'err' ?>"><?= $good ? 'READY' : 'NEEDS SETUP' ?></strong></td></tr>
      <?php endforeach; ?>
    </table>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
      <button class="btn primary" type="submit">Initialize / repair database →</button>
    </form>
    <p class="muted">This creates missing tables. It does not remove existing accounts. Alternatively import <code>database.sql</code> using phpMyAdmin.</p>
    <?php if ($allTables): ?><p class="ok">✓ Database ready. <a href="register.php">Create an account →</a></p><?php endif; ?>
  </section>
  <section class="box">
    <h2>Python AI service</h2>
    <p>Service: <strong class="<?= $modelOnline ? 'ok' : 'err' ?>"><?= $modelOnline ? 'Online' : 'Offline' ?></strong></p>
    <p>V3 model: <strong class="<?= $modelReady ? 'ok' : 'err' ?>"><?= $modelReady ? 'Loaded' : 'Not loaded yet' ?></strong></p>
    <p>Run <code>start-model-api.bat</code> after copying the trained V3 model into <code>model-api/model.keras</code>.</p>
    <p>Check <a href="http://127.0.0.1:5000/health" target="_blank" rel="noopener">Python health endpoint</a> after starting it.</p>
    <p class="muted">The account database and AI service are separate: MySQL stores users and text results; Python performs the classification.</p>
  </section>
</div>
<?php foot(); ?>
