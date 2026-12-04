<?php

$host = 'localhost';
$db = 'it3b_lab_db';
$user = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}

$totalCustomers = $pdo->query(
    "SELECT COUNT(*) FROM customers"
)->fetchColumn();

$totalComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers"
)->fetchColumn();

$availableComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers
    WHERE computer_status = 'available'"
)->fetchColumn();

$unavailableComputers = $pdo->query(
    "SELECT COUNT(*) FROM computers
    WHERE computer_status = 'unavailable'"
)->fetchColumn();

$activeTransactions = $pdo->query(
    "SELECT COUNT(*) FROM transactions
    WHERE transaction_status = 'active'"
)->fetchColumn();

$completedTransactions = $pdo->query(
    "SELECT COUNT(*) FROM transactions
    WHERE transaction_status = 'completed'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
</head>
<body>

    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <h1>Manager Dashboard</h1>

    <p>Total Customers: <?= $totalCustomers ?></p>

    <p>Total Computers: <?= $totalComputers ?></p>

    <p>Available Computers: <?= $availableComputers ?></p>

    <p>Unavailable Computers: <?= $unavailableComputers ?></p>

    <p>Active Transactions: <?= $activeTransactions ?></p>

    <p>Completed Transactions: <?= $completedTransactions ?></p>

</body>
</html>