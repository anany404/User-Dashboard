<?php
require 'config.php';
require 'auth_check.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    die('User ID required for editing.');
}
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) {
    die('User not found.');
}
?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'], ENT_QUOTES, 'UTF-8') ?>">

    Name: <input type="text" name="name" value="<?= htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8') ?>"><br><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8') ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?= htmlspecialchars($data['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>
    Address: <textarea name="address"><?= htmlspecialchars($data['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea><br><br>
    Password: <input type="password" name="password" placeholder="Leave blank to keep current"><br><br>

    <button type="submit">Update</button>
</form>
