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