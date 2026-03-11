<?php
require 'auth_check.php';
?>

<form action="insert.php" method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Address: <textarea name="address"></textarea><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Save</button>
</form>
