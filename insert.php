<?php
require 'config.php';
require 'auth_check.php';

// simple helper to avoid undefined index
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$password= $_POST['password'] ?? '';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO employees (name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $phone ?: null, $address ?: null, $hash]);

header("Location: users_list.php");
exit;
?>
