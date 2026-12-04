<?php

require_once '../../config/config.php';

// TOTAL CUSTOMERS
$totalCustomers = $pdo->query(
    "SELECT COUNT(*) FROM customers"
)->fetchColumn();

// TOTAL COMPUTERS
$totalComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers"
)->fetchColumn();

// AVAILABLE COMPUTERS
$availableComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers
    WHERE computer_status = 'available'"
)->fetchColumn();

// UNAVAILABLE COMPUTERS
$unavailableComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers
    WHERE computer_status = 'unavailable'"
)->fetchColumn();

// TOTAL TRANSACTIONS
$totalTransactions = $pdo->query(
    "SELECT COUNT(*) FROM transactions"
)->fetchColumn();

// ACTIVE TRANSACTIONS
$activeTransactions = $pdo->query(
    "SELECT COUNT(*) FROM transactions
    WHERE transaction_status = 'active'"
)->fetchColumn();

// COMPLETED TRANSACTIONS
$completedTransactions = $pdo->query(
    "SELECT COUNT(*) FROM transactions
    WHERE transaction_status = 'completed'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    
    <?php include '../../includes/navbar.php'; ?>

    <h1>Admin Dashboard</h1>

    <p>Total Customers: <?= $totalCustomers ?></p>

    <p>Total Computers: <?= $totalComputers ?></p>

    <p>Available Computers: <?= $availableComputers ?></p>

    <p>Unavailable Computers: <?= $unavailableComputers ?></p>

    <p>Total Transactions: <?= $totalTransactions ?></p>

    <p>Active Transactions: <?= $activeTransactions ?></p>

    <p>Completed Transactions: <?= $completedTransactions ?></p>

</body>
</html>