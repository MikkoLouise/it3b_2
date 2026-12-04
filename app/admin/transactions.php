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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Transactions</title>
</head>
<body>

    <?php include '../../includes/navbar.php'; ?>

    <h1>All Transactions</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Transaction ID</th>
            <th>Customer</th>
            <th>Computer</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Duration</th>
            <th>Status</th>
        </tr>

        <?php foreach ($transactions as $transaction): ?>

        <tr>

            <td><?= $transaction['transaction_id'] ?></td>

            <td><?= htmlspecialchars($transaction['customer_name']) ?></td>

            <td><?= htmlspecialchars($transaction['computer_name']) ?></td>

            <td><?= $transaction['transaction_start'] ?></td>

            <td><?= $transaction['transaction_end'] ?? 'Ongoing' ?></td>

            <td><?= $transaction['duration_minutes'] ?> minutes</td>

            <td><?= ucfirst($transaction['transaction_status']) ?></td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>