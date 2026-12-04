<?php

require_once '../../config/config.php';

$transactions = $pdo->query(
    "SELECT
        t.transaction_id,
        c.customer_name,
        pc.computer_name,
        t.transaction_start,
        t.transaction_end,
        t.transaction_duration,
        t.transaction_status
    FROM transactions t
    JOIN customers c
        ON t.customer_id = c.customer_id
    JOIN computers pc
        ON t.computer_id = pc.computer_id
    WHERE t.transaction_status = 'completed'
    ORDER BY t.transaction_end DESC"
)->fetchAll();

?>
