<?php
// Temp script for production: remove the 4 sample transactions.
// - donations: id 3 (Sayan Mondal, 10) and id 7 (Sk Alamgir, 10)
// - razorpay_transactions: rows linked to those donations
// - users: id 2423 (HFDM000001) and id 2424 (HFDM000005): joining_donation -> 0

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

// 1. Capture the donation rows to remove (ids 3,7 or names Sayan Mondal / Sk Alamgir)
$donIds = [];
$donRows = $pdo->query("SELECT id, razorpay_order_id, razorpay_payment_id FROM donations WHERE id IN (3,7) OR name IN ('Sayan Mondal','Sk Alamgir')")->fetchAll();
foreach ($donRows as $r) { $donIds[] = (int)$r->id; }
echo "donation ids to remove: " . implode(',', $donIds) . "\n";

// collect order/payment ids for razorpay_transactions deletion
$orders = [];
$payments = [];
foreach ($donRows as $r) {
    if (!empty($r->razorpay_order_id)) $orders[] = $r->razorpay_order_id;
    if (!empty($r->razorpay_payment_id)) $payments[] = $r->razorpay_payment_id;
}

// 2. Delete the donation rows
$idsSql = implode(',', array_fill(0, count($donIds), '?'));
$delDon = $pdo->prepare("DELETE FROM donations WHERE id IN ($idsSql)");
$delDon->execute($donIds);
echo "deleted donations: " . count($donIds) . "\n";

// 3. Delete razorpay_transactions linked to those orders/payments
if (count($orders) || count($payments)) {
    $conds = [];
    $params = [];
    if (count($orders)) { $conds[] = "order_id IN ('" . implode("','", $orders) . "')"; }
    if (count($payments)) { $conds[] = "payment_id IN ('" . implode("','", $payments) . "')"; }
    $where = implode(' OR ', $conds);
    $delTx = $pdo->prepare("DELETE FROM razorpay_transactions WHERE $where");
    $delTx->execute();
    echo "deleted razorpay_transactions linked to removed donations\n";
}

// 4. Zero the joining donation on users 2423 (HFDM000001) and 2424 (HFDM000005)
$upd = $pdo->prepare("UPDATE users SET joining_donation = 0, payment_status = 'pending', payment_reference = NULL WHERE id IN (2423,2424)");
$upd->execute();
echo "zeroed joining donation on users 2423,2424\n";

// 5. Verify
echo "remaining donations: " . $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn() . "\n";
echo "remaining users with joining_donation>0: " . $pdo->query("SELECT COUNT(*) FROM users WHERE joining_donation > 0")->fetchColumn() . "\n";
echo "remaining razorpay_transactions: " . $pdo->query("SELECT COUNT(*) FROM razorpay_transactions")->fetchColumn() . "\n";
