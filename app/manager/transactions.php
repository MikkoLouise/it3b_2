<?php
require_once '../../config/config.php';
require_once '../../includes/pricing.php';

$message = '';

// START TRANSACTION
if (isset($_POST['start_transaction'])) {

    $customerId = (int) $_POST['customer_id'];
    $computerId = (int) $_POST['computer_id'];

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "UPDATE computers
            SET computer_status = 'unavailable'
            WHERE computer_id = ?
            AND computer_status = 'available'"
        );

        $stmt->execute([$computerId]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Computer is unavailable.");
        }

        $stmt = $pdo->prepare(
            "INSERT INTO transactions
            (customer_id, computer_id)
            VALUES (?, ?)"
        );

        $stmt->execute([$customerId, $computerId]);

        $pdo->commit();

        header("Location: transactions.php");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $message = "Unable to start transaction.";
    }
}


// END TRANSACTION
if (isset($_POST['end_transaction'])) {

    $transactionId = (int) $_POST['transaction_id'];

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "SELECT computer_id,
                CURRENT_TIMESTAMP AS end_time,
                CEIL(
                    TIMESTAMPDIFF(
                        SECOND,
                        transaction_start,
                        CURRENT_TIMESTAMP
                    ) / 60
                ) AS elapsed_minutes
            FROM transactions
            WHERE transaction_id = ?
            AND transaction_status = 'active'
            FOR UPDATE"
        );

        $stmt->execute([$transactionId]);

        $transaction = $stmt->fetch();

        if (!$transaction) {
            throw new Exception("Transaction not found.");
        }

        // CALCULATE DURATION AND AMOUNT
        $duration = $transaction['elapsed_minutes'];

        $totalAmount = calculatePrice($duration);

        $stmt = $pdo->prepare(
            "UPDATE transactions
            SET transaction_end = ?,
                transaction_duration = ?,
                transaction_amount = ?,
                payment_status = 'unpaid',
                transaction_status = 'completed'
            WHERE transaction_id = ?"
        );

        $stmt->execute([
            $transaction['end_time'],
            $duration,
            $totalAmount,
            $transactionId
        ]);

        $stmt = $pdo->prepare(
            "UPDATE computers
            SET computer_status = 'available'
            WHERE computer_id = ?"
        );

        $stmt->execute([$transaction['computer_id']]);

        $pdo->commit();

        header("Location: transactions.php");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $message = "Unable to end transaction.";
    }
}

// GET CUSTOMERS
$customers = $pdo->query(
    "SELECT * FROM customers"
)->fetchAll();


// GET AVAILABLE COMPUTERS
$computers = $pdo->query(
    "SELECT * FROM computers
    WHERE computer_status = 'available'"
)->fetchAll();


// GET ACTIVE TRANSACTIONS
$transactions = $pdo->query(
    "SELECT
        t.transaction_id,
        c.customer_name,
        pc.computer_name,
        t.transaction_start,
        CEIL(
            TIMESTAMPDIFF(
                SECOND,
                t.transaction_start,
                CURRENT_TIMESTAMP
            ) / 60
        ) AS elapsed_minutes
    FROM transactions t
    JOIN customers c
        ON t.customer_id = c.customer_id
    JOIN computers pc
        ON t.computer_id = pc.computer_id
    WHERE t.transaction_status = 'active'
    ORDER BY t.transaction_start DESC"
)->fetchAll();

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
            <th>Estimated Amount</th>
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
                PHP <?= number_format(
                    calculatePrice($transaction['elapsed_minutes']),
                    2
                ) ?>
            </td>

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

    <br>

   

    <br><br>

    
</body>
</html>