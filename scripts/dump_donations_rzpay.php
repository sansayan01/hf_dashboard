<?php
$appDir  = '/home/u677813290/domains/hforg.in/public_html/dashboard';
$envFile = $appDir . '/.env';
if (!is_file($envFile)) { echo "err=.env not found\n"; exit(1); }
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$dbUser = null; $dbPass = null;
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#') continue;
    if (strpos($line, '=') === false) continue;
    list($k, $v) = explode('=', $line, 2);
    $k = trim($k); $v = trim($v, " \t\n\r\0\x0B\"'");
    if ($k === 'DB_USERNAME') $dbUser = $v;
    if ($k === 'DB_PASSWORD') $dbPass = $v;
}
if ($dbUser === null || $dbPass === null) { echo "err=no creds\n"; exit(1); }
$pdo = new PDO('mysql:host=127.0.0.1;dbname=u677813290_cK1st;charset=utf8mb4', $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, PDO::ATTR_EMULATE_PREPARES => false]);
$pdo->exec('SET NAMES utf8mb4');
echo "DONATIONS (id, name, amount, order, payment):\n";
$don = $pdo->query('SELECT id, name, amount, razorpay_order_id, razorpay_payment_id FROM donations ORDER BY id')->fetchAll();
foreach ($don as $r) {
    echo 'id=' . $r->id . '|name=' . ($r->name ?? '') . '|amount=' . $r->amount . '|order=' . ($r->razorpay_order_id ?: 'NULL') . '|payment=' . ($r->razorpay_payment_id ?: 'NULL') . "\n";
}
echo "\nRAZORPAY_TX (id, order_id, payment_id, amount, status):\n";
$tx = $pdo->query('SELECT id, order_id, payment_id, amount, status FROM razorpay_transactions ORDER BY id')->fetchAll();
foreach ($tx as $r) {
    echo 'id=' . $r->id . '|order=' . ($r->order_id ?: 'NULL') . '|payment=' . ($r->payment_id ?: 'NULL') . '|amount=' . $r->amount . '|status=' . $r->status . "\n";
}
