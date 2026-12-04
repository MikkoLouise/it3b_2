<?php
require_once '../../config/config.php';

$computers = $pdo->query(
    "SELECT * FROM computers
    ORDER BY computer_id ASC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Computers</title>
</head>
<body>

    <?php include '../../includes/navbar.php'; ?>

    <h1>Computer Monitoring</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Computer ID</th>
            <th>Computer Name</th>
            <th>Status</th>
            <th>Date Added</th>
        </tr>

        <?php foreach ($computers as $computer): ?>

        <tr>
            <td><?= $computer['computer_id'] ?></td>

            <td><?= htmlspecialchars($computer['computer_name']) ?></td>

            <td><?= ucfirst($computer['computer_status']) ?></td>

            <td><?= $computer['computer_added_at'] ?></td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>