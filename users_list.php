<?php
require 'config.php';
// auth handled in header.php

try {
    if (isset($pdo)) {
        $stmt = $pdo->query("SHOW TABLES LIKE 'employees'");
        if ($stmt->rowCount() == 0) throw new Exception("Table 'employees' does not exist.");
        $stmt = $pdo->prepare("SELECT id, name, email, role, phone, address FROM employees");
        $stmt->execute();
        $users = $stmt->fetchAll();
    } else {
        throw new Exception("Database connection not established.");
    }
} catch (PDOException $e) {
    $users = [];
}
?>
<?php include 'header.php'; ?>

<div class="page-header flex-wrap mb-4">
  <h4 style="font-weight:600; margin:0;">Users &amp; Employees</h4>
  <a href="user_add.php" class="btn btn-success btn-sm">
    <i class="mdi mdi-account-plus"></i> Add User
  </a>
</div>

<?php if (!empty($_GET['added'])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    User added successfully!
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
  </div>
<?php endif; ?>

<div class="user-table-card mb-4">
  <div class="section-header">
    <h5><i class="mdi mdi-account-group mr-2 text-primary"></i>All Users</h5>
    <input type="text" id="listSearch" class="form-control form-control-sm"
           style="max-width:220px;font-size:13px;"
           placeholder="Search…" oninput="filterList(this.value)" />
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover mb-0">
      <thead class="thead-dark">
        <tr>
          <th style="width:44px;">#</th>
          <th>Name</th>
          <th class="d-none d-sm-table-cell">Email</th>
          <th class="d-none d-md-table-cell">Phone</th>
          <th>Role</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="listBody">
        <?php if (empty($users)): ?>
        <tr><td colspan="6" class="text-center py-4 text-muted">No users found.</td></tr>
        <?php else: ?>
        <?php foreach($users as $i => $u):
          $colors = ['#667eea','#43cea2','#f7971e','#f953c6','#185a9d','#b91d73'];
          $color  = $colors[$i % count($colors)];
          $init   = strtoupper(substr($u['name'],0,1));
        ?>
        <tr class="list-row"
            data-name="<?= strtolower(htmlspecialchars($u['name'],  ENT_QUOTES)) ?>"
            data-email="<?= strtolower(htmlspecialchars($u['email'], ENT_QUOTES)) ?>">
          <td><span class="avatar-badge" style="background:<?= $color ?>;"><?= $init ?></span></td>
          <td><strong><?= htmlspecialchars($u['name'],  ENT_QUOTES,'UTF-8') ?></strong></td>
          <td class="d-none d-sm-table-cell text-muted" style="font-size:13px;">
            <?= htmlspecialchars($u['email'], ENT_QUOTES,'UTF-8') ?>
          </td>
          <td class="d-none d-md-table-cell text-muted" style="font-size:13px;">
            <?= $u['phone'] ? htmlspecialchars($u['phone'], ENT_QUOTES,'UTF-8') : '—' ?>
          </td>
          <td>
            <span class="role-badge role-<?= htmlspecialchars($u['role'], ENT_QUOTES) ?>">
              <?= ucfirst(htmlspecialchars($u['role'], ENT_QUOTES,'UTF-8')) ?>
            </span>
          </td>
          <td>
            <a href="user_edit.php?id=<?= urlencode($u['id']) ?>" class="btn btn-primary btn-sm">
              <i class="mdi mdi-pencil"></i><span class="d-none d-md-inline"> Edit</span>
            </a>
            <a href="user_delete.php?id=<?= urlencode($u['id']) ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete <?= htmlspecialchars($u['name'], ENT_QUOTES) ?>?')">
              <i class="mdi mdi-delete"></i><span class="d-none d-md-inline"> Del</span>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function filterList(q) {
  q = q.toLowerCase().trim();
  document.querySelectorAll('#listBody .list-row').forEach(function(r) {
    r.style.display = (!q || r.dataset.name.includes(q) || r.dataset.email.includes(q)) ? '' : 'none';
  });
}
</script>

<?php include 'footer.php'; ?>
