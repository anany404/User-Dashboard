<?php
require 'config.php';
require 'auth_check.php';

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: users_list.php');
exit;
