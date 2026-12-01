<?php
require_once __DIR__ . '/../config/config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>User Registration</h1>
    <form method="POST" action="register.php">
        <label>Username</label>
        <input type="text" name="username" required>
        <br>
        <br>
        <label>Email</label>
        <input type="email" name="email" required>
        <br>
        <br>
        <label>Password</label>
        <input type="password" name="password" required>
        <br>
        <br>
    <button type="button" onclick="window.location.href='../index.php'">Back</button>
        <button type="submit">Register</button>
    </form>
</body>
</html>