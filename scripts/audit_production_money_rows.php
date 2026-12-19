<?php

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

$out = [];

// joining_donations on users
try {
    $rows = $pdo->query(
        'SELECT id, employee_id, name, email, joining_donation, joining_donation_paid, created_at
             FROM users
             WHERE joining_donation IS NOT NULL AND joining_donation > 0
             ORDER BY created_at, id'
    )->fetchAll();
    $out[] = 'JOINING_DONATIONS_USERS=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $name = $r->name ? trim($r->name) : '';
        $email = $r->email ? trim($r->email) : '';
        $paid = (int) ($r->joining_donation_paid ?? 0);
        $out[] = 'u=' . $r->id
            . '|eid=' . ($r->employee_id ?? '')
            . '|name=' . $name
            . '|email=' . $email
            . '|jd=' . $r->joining_donation
            . '|paid=' . $paid
            . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_joining_users=' . $e->getMessage() . "\n";
}

// membership_applications
try {
    $rows = $pdo->query(
        'SELECT id, name, email, amount, status, created_at
             FROM membership_applications
             ORDER BY id'
    )->fetchAll();
    $out[] = 'MEMBERSHIP_APPS=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $out[] = 'm=' . $r->id . '|name=' . ($r->name ?? '') . '|email=' . ($r->email ?? '') . '|amount=' . $r->amount . '|status=' . $r->status . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_membership=' . $e->getMessage() . "\n";
}

// medicines
try {
    $rows = $pdo->query(
        'SELECT id, patient_name, amount, status, created_at
             FROM medicines
             ORDER BY id'
    )->fetchAll();
    $out[] = 'MEDICINES=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $out[] = 'med=' . $r->id . '|patient=' . ($r->patient_name ?? '') . '|amount=' . $r->amount . '|status=' . $r->status . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_medicines=' . $e->getMessage() . "\n";
}

// pathology
try {
    $rows = $pdo->query(
        'SELECT id, patient_name, amount, status, created_at
             FROM pathology
             ORDER BY id'
    )->fetchAll();
    $out[] = 'PATHOLOGY=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $out[] = 'path=' . $r->id . '|patient=' . ($r->patient_name ?? '') . '|amount=' . $r->amount . '|status=' . $r->status . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_pathology=' . $e->getMessage() . "\n";
}

// Razorpay transactions
try {
    $rows = $pdo->query(
        'SELECT id, payment_id, amount, currency, status, created_at
             FROM razorpay_transactions
             ORDER BY id'
    )->fetchAll();
    $out[] = 'RAZORPAY_TX=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $out[] = 'rz=' . $r->id . '|payid=' . ($r->payment_id ?? '') . '|amount=' . $r->amount . '|currency=' . $r->currency . '|status=' . $r->status . '|created=' . $r->created_at . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_razorpay=' . $e->getMessage() . "\n";
}

// donations
try {
    $rows = $pdo->query(
        'SELECT id, name, email, amount, status, source, created_at, razorpay_order_id
             FROM donations
             ORDER BY id'
    )->fetchAll();
    $out[] = 'DONATIONS=' . count($rows) . "\n";
    foreach ($rows as $r) {
        $order = $r->razorpay_order_id ? trim($r->razorpay_order_id) : '';
        $out[] = 'd=' . $r->id . '|name=' . ($r->name ?? '') . '|email=' . ($r->email ?? '') . '|amount=' . $r->amount . '|status=' . $r->status . '|source=' . $r->source . '|created=' . $r->created_at . '|order=' . $order . "\n";
    }
} catch (\Throwable $e) {
    $out[] = 'err_donations=' . $e->getMessage() . "\n";
}

echo implode('', $out);
