<?php

require_once '../../config/config.php';

$message = '';

if (isset($_POST['add_customer'])) {

    $name = trim($_POST['customer_name']);
    $age = filter_var(
        $_POST['customer_age'],
        FILTER_VALIDATE_INT
    );
    $contact = trim($_POST['customer_contactnum']);

    if ($name !== '' && $age !== false && $age > 0
        && $contact !== '') {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO customers
                (customer_name, customer_age, customer_contactnum)
                VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $age, $contact]);

            header("Location: customers.php");
            exit;

        } catch (PDOException $e) {
            $message = "Unable to add customer. Check for duplicates.";
        }

    } else {
        $message = "Please enter valid customer details.";
    }
}

$customers = $pdo->query(
    "SELECT * FROM customers
    ORDER BY customer_id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Customers</title>
</head>
<body>

    <?php include '../../includes/navbar.php'; ?>

    <h1>Manage Customers</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <input type="text"
               name="customer_name"
               placeholder="Customer Name"
               required>

        <input type="number"
               name="customer_age"
               placeholder="Age"
               min="1"
               required>

        <input type="text"
               name="customer_contactnum"
               placeholder="Contact Number"
               maxlength="20"
               required>

        <button type="submit" name="add_customer">
            Add Customer
        </button>

    </form>

    <br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Contact Number</th>
            <th>Created At</th>
        </tr>

        <?php foreach ($customers as $customer): ?>

        <tr>
            <td><?= $customer['customer_id'] ?></td>

            <td><?= htmlspecialchars($customer['customer_name']) ?></td>

            <td><?= $customer['customer_age'] ?></td>

            <td><?= htmlspecialchars($customer['customer_contactnum']) ?></td>

            <td><?= $customer['customer_created_at'] ?></td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>