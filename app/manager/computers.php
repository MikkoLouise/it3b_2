<?php
require_once '../../config/config.php';

$computers = $pdo->query(
    "SELECT * FROM computers
    ORDER BY computer_id ASC"
)->fetchAll();

?>