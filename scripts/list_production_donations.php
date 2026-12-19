<?php

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=u677813290_cK1st;charset=utf8mb4',
        'u677813290_ck1st_user',
        'REDACTED',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]
    );
    $pdo->exec('SET NAMES utf8mb4');

    $rows = $pdo->query('SELECT id, name, email, amount, status, source, created_at, razorpay_order_id FROM donations ORDER BY id')->fetchAll();

    echo "rows=" . count($rows) . "\n";
    foreach ($rows as $r) {
        $email = $r->email ? trim($r->email) : '';
        $name  = $r->name  ? trim($r->name)  : '';
        $order = $r->razorpay_order_id ? trim($r->razorpay_order_id) : '';
        echo "id={$r->id}|name={$name}|email={$email}|amount={$r->amount}|status={$r->status}|source={$r->source}|created={$r->created_at}|order={$order}\n";
    }
} catch (\Throwable $e) {
    echo "err=" . $e->getMessage() . "\n";
}
