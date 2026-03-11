<?php
require 'config.php';
// auth handled in header.php

if (!isset($_GET['id'])) { header('Location: users_list.php'); exit; }

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { header('Location: users_list.php'); exit; }

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $role    = $_POST['role'] ?? $user['role'];

    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE employees SET name=?,email=?,phone=?,address=?,password=?,role=? WHERE id=?");
        $stmt->execute([$name,$email,$phone?:null,$address?:null,$pass,$role,$id]);
    } else {
        $stmt = $pdo->prepare("UPDATE employees SET name=?,email=?,phone=?,address=?,role=? WHERE id=?");
        $stmt->execute([$name,$email,$phone?:null,$address?:null,$role,$id]);
    }
    header("Location: users_list.php");
    exit;
}
?>
<?php include 'header.php'; ?>

<div class="page-header mb-4">
  <h4 style="font-weight:600;">Edit User</h4>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-sm-10 col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Update Details</h5>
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
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name'], ENT_QUOTES,'UTF-8') ?>" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'], ENT_QUOTES,'UTF-8') ?>" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '', ENT_QUOTES,'UTF-8') ?>">
          </div>
          <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($user['address'] ?? '', ENT_QUOTES,'UTF-8') ?></textarea>
          </div>
          <div class="form-group">
            <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control" placeholder="••••••">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
              <option value="employee" <?= $user['role']==='employee'?'selected':'' ?>>Employee</option>
              <option value="admin"    <?= $user['role']==='admin'   ?'selected':'' ?>>Admin</option>
            </select>
          </div>
          <div class="d-flex justify-content-between mt-4">
            <button type="submit" name="update" class="btn btn-success">Update User</button>
            <a href="users_list.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
