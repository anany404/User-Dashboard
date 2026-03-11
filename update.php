<?php
require 'config.php';
require 'auth_check.php';

$id      = intval($_POST['id'] ?? 0);
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE employees SET name=?, email=?, phone=?, address=?, password=? WHERE id=?");
    $stmt->execute([$name, $email, $phone ?: null, $address ?: null, $password, $id]);
} else {
    $stmt = $pdo->prepare("UPDATE employees SET name=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->execute([$name, $email, $phone ?: null, $address ?: null, $id]);
}

header("Location: users_list.php");
exit;
?>
