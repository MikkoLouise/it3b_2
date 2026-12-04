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