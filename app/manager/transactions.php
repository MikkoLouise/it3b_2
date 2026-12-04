<?php
require_once '../../config/config.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Transactions</title>
</head>
<body>

    <?php include '../../includes/navbar.php'; ?>

    <h1>Manage Transactions</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <h2>Start Transaction</h2>

    <form method="POST">

        <select name="customer_id" required>

            <option value="">Select Customer</option>

            <?php foreach ($customers as $customer): ?>

                <option value="<?= $customer['customer_id'] ?>">
                    <?= htmlspecialchars($customer['customer_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <select name="computer_id" required>

            <option value="">Select Computer</option>

            <?php foreach ($computers as $computer): ?>

                <option value="<?= $computer['computer_id'] ?>">
                    <?= htmlspecialchars($computer['computer_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit" name="start_transaction">
            Start Session
        </button>

    </form>

    <h2>Active Transactions</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Computer</th>
            <th>Start Time</th>
            <th>Duration</th>
            <th>Action</th>
        </tr>

        <?php foreach ($transactions as $transaction): ?>

        <tr>

            <td><?= $transaction['transaction_id'] ?></td>

            <td><?= htmlspecialchars($transaction['customer_name']) ?></td>

            <td><?= htmlspecialchars($transaction['computer_name']) ?></td>

            <td><?= $transaction['transaction_start'] ?></td>

            <td><?= $transaction['elapsed_minutes'] ?> minutes</td>

            <td>

                <form method="POST">

                    <input type="hidden"
                        name="transaction_id"
                        value="<?= $transaction['transaction_id'] ?>">

                    <button type="submit" name="end_transaction">
                        End Session
                    </button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>