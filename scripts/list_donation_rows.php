<?php
// Temp read-only script: list donation rows from the live app DB.
// Runs on the server. Uses DB credentials read from the server .env at runtime.

$appDir  = '/home/u677813290/domains/hforg.in/public_html/dashboard';
$envFile = $appDir . '/.env';

if (!is_file($envFile)) {
    echo 'err=.env not found' . "\n";
    exit(1);
}

$envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$dbUser = null;
$dbPass = null;

foreach ($envLines as $line) {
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
    echo 'err=could not read DB_USERNAME / DB_PASSWORD from .env' . "\n";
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

$rows = $pdo->query(
    'SELECT id, name, email, amount, status, source, created_at, razorpay_order_id
         FROM donations
         ORDER BY id'
)->fetchAll();

echo 'rows=' . count($rows) . "\n";
foreach ($rows as $r) {
    $name  = $r->name  ? trim($r->name)  : '';
    $email = $r->email ? trim($r->email) : '';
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
