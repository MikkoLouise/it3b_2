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
        t.transaction_status,
        t.transaction_amount,
        t.payment_status,
        t.payment_date
    FROM transactions t
    JOIN customers c
        ON t.customer_id = c.customer_id
    JOIN computers pc
        ON t.computer_id = pc.computer_id
    WHERE t.transaction_status = 'completed'
    ORDER BY t.transaction_end DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction History</title>
</head>
<body>

    <?php include '../../includes/navbar.php'; ?>

    <h1>Transaction History</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Computer</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Amount</th>
            <th>Payment Status</th>
            <th>Payment Date</th>
        </tr>

        <?php foreach ($transactions as $transaction): ?>

        <tr>

            <td><?= $transaction['transaction_id'] ?></td>

            <td><?= htmlspecialchars($transaction['customer_name']) ?></td>

            <td><?= htmlspecialchars($transaction['computer_name']) ?></td>

            <td><?= $transaction['transaction_start'] ?></td>

            <td><?= $transaction['transaction_end'] ?></td>

            <td><?= $transaction['transaction_duration'] ?> minutes</td>

            <td><?= ucfirst($transaction['transaction_status']) ?></td>

            <td>
                <?= $transaction['transaction_amount'] !== null
                    ? 'PHP ' . number_format($transaction['transaction_amount'], 2)
                    : 'Not Recorded' ?>
            </td>

            <td>
                <?= $transaction['transaction_amount'] !== null
                    ? ucfirst($transaction['payment_status'])
                    : 'Not Recorded' ?>
            </td>

            <td>
                <?= $transaction['payment_date'] ?? 'N/A' ?>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>