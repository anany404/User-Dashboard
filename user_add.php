<?php
require 'config.php';
// auth handled in header.php

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']     ?? '');
    $email   = strtolower(trim($_POST['email']    ?? ''));
    $password= $_POST['password']  ?? '';
    $role    = $_POST['role']      ?? 'employee';
    $phone   = trim($_POST['phone']    ?? '');
    $address = trim($_POST['address']  ?? '');

    if (!$name)                                    $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (strlen($password) < 6)                     $errors[] = 'Password must be at least 6 characters';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO employees (name,email,password,role,phone,address) VALUES (?,?,?,?,?,?)');
        try {
            $stmt->execute([$name, $email, $hash, $role, $phone ?: null, $address ?: null]);
            header('Location: users_list.php?added=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Email already exists or database error';
        }
    }
}
?>
<?php include 'header.php'; ?>

<div class="page-header mb-4">
  <h4 style="font-weight:600;">Add New User</h4>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-sm-10 col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">User Details</h5>
      </div>
      <div class="card-body">

        <?php if ($errors): ?>
          <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
              <option value="employee" <?= (($_POST['role'] ?? '')==='employee')?'selected':'' ?>>Employee</option>
              <option value="admin"    <?= (($_POST['role'] ?? '')==='admin')   ?'selected':'' ?>>Admin</option>
            </select>
          </div>
          <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-success">Add User</button>
            <a href="users_list.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
