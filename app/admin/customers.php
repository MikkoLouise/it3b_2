<?php

require_once '../../config/config.php';

$message = '';

// ADD CUSTOMER
if (isset($_POST['add_customer'])) {

    $name = trim($_POST['customer_name']);
    $age = (int) $_POST['customer_age'];
    $contact = trim($_POST['customer_contactnum']);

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
        $message = "Unable to add customer.";
    }
}


// UPDATE CUSTOMER
if (isset($_POST['update_customer'])) {

    $id = (int) $_POST['customer_id'];
    $name = trim($_POST['customer_name']);
    $age = (int) $_POST['customer_age'];
    $contact = trim($_POST['customer_contactnum']);

    try {

        $stmt = $pdo->prepare(
            "UPDATE customers
            SET customer_name = ?,
                customer_age = ?,
                customer_contactnum = ?
            WHERE customer_id = ?"
        );

        $stmt->execute([$name, $age, $contact, $id]);

        header("Location: customers.php");
        exit;

    } catch (PDOException $e) {
        $message = "Unable to update customer.";
    }
}


// DELETE CUSTOMER
if (isset($_POST['delete_customer'])) {

    $id = (int) $_POST['customer_id'];

    try {

        $stmt = $pdo->prepare(
            "DELETE FROM customers
            WHERE customer_id = ?"
        );

        $stmt->execute([$id]);

        header("Location: customers.php");
        exit;

    } catch (PDOException $e) {
        $message = "Cannot delete customer with transactions.";
    }
}


// GET CUSTOMERS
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

    <h2>Add Customer</h2>

    <form method="POST">

        <input type="text"
               name="customer_name"
               placeholder="Customer Name"
               maxlength="50"
               required>

        <input type="number"
               name="customer_age"
               placeholder="Age"
               min="1"
               required>

        <input type="text"
               name="customer_contactnum"
               placeholder="Contact Number"
               maxlength="11"
               required>

        <button type="submit" name="add_customer">
            Add Customer
        </button>

    </form>

    <h2>Customer List</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Contact Number</th>
            <th>Date Created</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($customers as $customer): ?>

        <tr>

            <td><?= $customer['customer_id'] ?></td>

            <td colspan="3">

                <form method="POST">

                    <input type="hidden"
                        name="customer_id"
                        value="<?= $customer['customer_id'] ?>">

                    <input type="text"
                        name="customer_name"
                        maxlength="50"
                        value="<?= htmlspecialchars($customer['customer_name']) ?>"
                        required>

                    <input type="number"
                        name="customer_age"
                        min="1"
                        value="<?= (int) $customer['customer_age'] ?>"
                        required>

                    <input type="text"
                        name="customer_contactnum"
                        maxlength="11"
                        value="<?= htmlspecialchars($customer['customer_contactnum']) ?>"
                        required>

                    <button type="submit" name="update_customer">
                        Update
                    </button>

                </form>

            </td>

            <td><?= $customer['customer_created_at'] ?></td>

            <td>

                <form method="POST">

                    <input type="hidden"
                        name="customer_id"
                        value="<?= $customer['customer_id'] ?>">

                    <button type="submit"
                            name="delete_customer"
                            onclick="return confirm('Delete this customer?')">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>