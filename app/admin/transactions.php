<?php

require '../../config/config.php';

// GET ALL TRANSACTIONS
$transactions = $pdo->query(
    "SELECT
        t.transaction_id,
        c.customer_name,
        pc.computer_name,
        t.transaction_start,
        t.transaction_end,
        TIMESTAMPDIFF(
            MINUTE,
            t.transaction_start,
            COALESCE(t.transaction_end, CURRENT_TIMESTAMP)
        ) AS duration_minutes,
        t.transaction_status
    FROM transactions t
    JOIN customers c
        ON t.customer_id = c.customer_id
    JOIN computers pc
        ON t.computer_id = pc.computer_id
    ORDER BY t.transaction_start DESC"
)->fetchAll();

?>