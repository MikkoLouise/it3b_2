<?php

require '../../config/config.php';

$message = '';

// ADD COMPUTER
if (isset($_POST['add_computer'])) {

    $name = trim($_POST['computer_name']);

    try {

        $stmt = $pdo->prepare(
            "INSERT INTO computers (computer_name)
            VALUES (?)"
        );

        $stmt->execute([$name]);

        header("Location: computers.php");
        exit;

    } catch (PDOException $e) {
        $message = "Unable to add computer.";
    }
}


// UPDATE COMPUTER
if (isset($_POST['update_computer'])) {

    $id = (int) $_POST['computer_id'];
    $name = trim($_POST['computer_name']);
    $status = $_POST['computer_status'];

    try {

        if (!in_array($status, ['available', 'unavailable'], true)) {
            throw new Exception("Invalid computer status.");
        }

        $pdo->beginTransaction();

        // LOCK COMPUTER RECORD
        $stmt = $pdo->prepare(
            "SELECT computer_id FROM computers
            WHERE computer_id = ?
            FOR UPDATE"
        );

        $stmt->execute([$id]);

        if (!$stmt->fetch()) {
            throw new Exception("Computer not found.");
        }

        // CHECK ACTIVE TRANSACTIONS
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM transactions
            WHERE computer_id = ?
            AND transaction_status = 'active'"
        );

        $stmt->execute([$id]);

        $active = $stmt->fetchColumn();

        if ($active > 0) {
            throw new Exception("Computer has an active transaction.");
        }

        $stmt = $pdo->prepare(
            "UPDATE computers
            SET computer_name = ?,
                computer_status = ?
            WHERE computer_id = ?"
        );

        $stmt->execute([$name, $status, $id]);

        $pdo->commit();

        header("Location: computers.php");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $message = "Unable to update computer. Check its status or name.";
    }
}


// DELETE COMPUTER
if (isset($_POST['delete_computer'])) {

    $id = (int) $_POST['computer_id'];

    try {

        $stmt = $pdo->prepare(
            "DELETE FROM computers
            WHERE computer_id = ?"
        );

        $stmt->execute([$id]);

        header("Location: computers.php");
        exit;

    } catch (PDOException $e) {
        $message = "Cannot delete computer with transaction records.";
    }
}


// GET COMPUTERS
$computers = $pdo->query(
    "SELECT * FROM computers
    ORDER BY computer_id ASC"
)->fetchAll();

?>
