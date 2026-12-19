<?php
// Temp read-only script: dump users schema and rows with joining_donation > 0, on the production server.

$appDir  = '/home/u677813290/domains/hforg.in/public_html/dashboard';
$envFile = $appDir . '/.env';

if (!is_file($envFile)) {
    echo "err=.env not found\n";
    exit(1);
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$dbUser = null;
$dbPass = null;

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#') {
        continue;
    }
    if (strpos($line, '=') === false) {
        continue;
    }
    list($key, $value) = explode('=', $line, 2);
    $key   = trim($key);
    $value = trim($value, " \t\n\r\0\x0B\"'");

    if ($key === 'DB_USERNAME') {
        $dbUser = $value;
    }
    if ($key === 'DB_PASSWORD') {
        $dbPass = $value;
    }
}

if ($dbUser === null || $dbPass === null) {
    echo "err=could not read DB username/password from .env\n";
    exit(1);
}

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=u677813290_cK1st;charset=utf8mb4',
    $dbUser,
    $dbPass,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
$pdo->exec('SET NAMES utf8mb4');

echo "USERS COLUMNS:\n";
$cols = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $c) {
    echo $c['Field'] . '|' . $c['Type'] . '|' . $c['Null'] . "\n";
}
echo "\nUSERS ROWS WITH joining_donation > 0:\n";
try {
    $rows = $pdo->query(
        'SELECT id, employee_id, designation, joining_donation, payment_status, payment_reference, created_at
             FROM users
             WHERE joining_donation IS NOT NULL AND joining_donation > 0
             ORDER BY id'
    )->fetchAll();
    echo "count=" . count($rows) . "\n";
    foreach ($rows as $r) {
        echo 'id=' . $r->id
            . '|eid=' . ($r->employee_id ?? '')
            . '|designation=' . ($r->designation ?? '')
            . '|jd=' . $r->joining_donation
            . '|status=' . ($r->payment_status ?? '')
            . '|ref=' . ($r->payment_reference ?? '')
            . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    echo 'err=' . $e->getMessage() . "\n";
}
