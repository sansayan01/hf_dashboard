<?php
// Temp read-only script: list donation rows from the live app's DB.
// Loads the app's .env BEFORE querying so DB_* values are present.

$appDir = '/home/u677813290/domains/hforg.in/public_html/dashboard';
$envFile = $appDir . '/.env';

if (!is_file($envFile)) {
    echo 'err=.env not found at ' . $envFile . "\n";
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
    [$key, $value] = explode('=', $line, 2);
    $key   = trim($key);
    $value = trim($value);
    if ($key === '') {
        continue;
    }
    if ($key === 'DB_USERNAME') {
        $dbUser = $value;
    }
    if ($key === 'DB_PASSWORD') {
        $dbPass = $value;
    }
}

if ($dbUser === null || $dbPass === null) {
    echo 'err=could not read DB_USERNAME / DB_PASSWORD from .env' . "\n";
    exit(1);
}

putenv("DB_USERNAME={$dbUser}");
putenv("DB_PASSWORD={$dbPass}");

$dsn  = 'mysql:host=127.0.0.1;dbname=u677813290_cK1st;charset=utf8mb4';
$user = $dbUser;
$pass = $dbPass;

$opts = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opts);
    $pdo->exec('SET NAMES utf8mb4');

    $rows = $pdo->query(
        'SELECT id, name, email, amount, status, source, created_at, razorpay_order_id
             FROM donations
             ORDER BY id'
    )->fetchAll();

    echo 'rows=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $email = $r->email ? trim($r->email) : '';
        $name  = $r->name  ? trim($r->name)  : '';
        $order = $r->razorpay_order_id ? trim($r->razorpay_order_id) : '';
        echo 'id=' . $r->id
            . '|name=' . $name
            . '|email=' . $email
            . '|amount=' . $r->amount
            . '|status=' . $r->status
            . '|source=' . $r->source
            . '|created=' . $r->created_at
            . '|order=' . $order . "\n";
    }
} catch (\Throwable $e) {
    echo 'err=' . $e->getMessage() . "\n";
}
