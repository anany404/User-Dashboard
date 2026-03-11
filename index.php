<?php
require 'auth_check.php';
require 'config.php';

$employees = [];
$totalEmployees = 0;
$totalAdmins = 0;

try {
    if (isset($pdo)) {
        $stmt = $pdo->query("SHOW TABLES LIKE 'employees'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("SELECT id, name, email, role, phone FROM employees ORDER BY id DESC");
            $employees = $stmt->fetchAll();
            $totalEmployees = count($employees);
            foreach ($employees as $emp) {
                if ($emp['role'] === 'admin') $totalAdmins++;
            }
        }
    }
} catch (PDOException $e) { /* silent */ }

include 'header.php';
?>

<style>
  /* Stat cards */
  .stat-card { border-radius: 10px; padding: 18px 14px; color: #fff; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.12); transition: transform .2s; }
  .stat-card:hover { transform: translateY(-2px); }
  .stat-card .stat-icon { font-size: 1.9rem; opacity: .85; }
  .stat-card .stat-info h4 { margin: 0; font-size: 1.5rem; font-weight: 700; line-height: 1; }
  .stat-card .stat-info p  { margin: 4px 0 0; font-size: .82rem; opacity: .9; }
  .bg-grad-blue   { background: linear-gradient(135deg, #667eea, #764ba2); }
  .bg-grad-green  { background: linear-gradient(135deg, #43cea2, #185a9d); }
  .bg-grad-orange { background: linear-gradient(135deg, #f7971e, #ffd200); color: #333 !important; }
  .bg-grad-red    { background: linear-gradient(135deg, #f953c6, #b91d73); }
  /* User table */
  .user-table-card { border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.07); background: #fff; }
  .section-header  { padding: 16px 18px 12px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
  .section-header h5 { margin: 0; font-weight: 600; }
  .avatar-badge { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #fff; flex-shrink: 0; }
  .role-badge { font-size: 11px; padding: 3px 10px; border-radius: 20px; font-weight: 600; }
  .role-admin    { background: #ffe0e6; color: #b91d73; }
  .role-employee { background: #e0f0ff; color: #185a9d; }
  .role-user     { background: #e6ffe0; color: #185a9d; }
  #userSearchInput { max-width: 200px; font-size: 13px; }
  #noUserFound { display: none; }
</style>

<div class="container-fluid">

  <!-- Page Header -->
  <div class="page-header flex-wrap mb-4">
    <h3>Hello, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?> 👋</h3>
    <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
      <button class="btn btn-sm bg-white btn-icon-text border"><i class="mdi mdi-email btn-icon-prepend"></i> Email</button>
      <button class="btn btn-sm bg-white btn-icon-text border"><i class="mdi mdi-printer btn-icon-prepend"></i> Print</button>
      <a href="user_add.php" class="btn btn-sm btn-success"><i class="mdi mdi-account-plus"></i> Add User</a>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="row mb-4">
    <div class="col-6 col-md-3 mb-3">
      <div class="stat-card bg-grad-blue">
        <div class="stat-icon"><i class="mdi mdi-account-multiple"></i></div>
        <div class="stat-info"><h4><?= $totalEmployees ?></h4><p>Total Users</p></div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
      <div class="stat-card bg-grad-green">
        <div class="stat-icon"><i class="mdi mdi-shield-account"></i></div>
        <div class="stat-info"><h4><?= $totalAdmins ?></h4><p>Admins</p></div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
      <div class="stat-card bg-grad-orange">
        <div class="stat-icon"><i class="mdi mdi-account-check"></i></div>
        <div class="stat-info"><h4><?= $totalEmployees - $totalAdmins ?></h4><p>Employees</p></div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
      <div class="stat-card bg-grad-red">
        <div class="stat-icon"><i class="mdi mdi-trending-up"></i></div>
        <div class="stat-info"><h4>0</h4><p>Active Projects</p></div>
      </div>
    </div>
  </div>

  <!-- USERS TABLE -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="user-table-card">
        <div class="section-header">
          <h5><i class="mdi mdi-account-group mr-2 text-primary"></i>Users &amp; Employees</h5>
          <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
            <input type="text" id="userSearchInput" class="form-control form-control-sm"
                   placeholder="Search name or email…" oninput="filterUsers(this.value)" />
            <a href="users_list.php" class="btn btn-sm btn-outline-warning">View All</a>
          </div>
        </div>

        <?php if (empty($employees)): ?>
          <div class="text-center py-5 text-muted">
            <i class="mdi mdi-account-off" style="font-size:3rem;opacity:.4;"></i>
            <p class="mt-2">No users yet. <a href="user_add.php">Add the first user</a>.</p>
          </div>
        <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead style="background:#f8f9fc;">
              <tr>
                <th style="width:44px;">#</th>
                <th>Name</th>
                <th class="d-none d-sm-table-cell">Email</th>
                <th class="d-none d-md-table-cell">Phone</th>
                <th>Role</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="userTableBody">
              <?php
                $colors = ['#667eea','#43cea2','#f7971e','#f953c6','#185a9d','#b91d73','#764ba2','#e67e22'];
                foreach ($employees as $i => $u):
                  $initials = strtoupper(substr($u['name'], 0, 1));
                  $color = $colors[$i % count($colors)];
              ?>
              <tr class="user-row"
                  data-name="<?= strtolower(htmlspecialchars($u['name'], ENT_QUOTES)) ?>"
                  data-email="<?= strtolower(htmlspecialchars($u['email'], ENT_QUOTES)) ?>">
                <td><span class="avatar-badge" style="background:<?= $color ?>;"><?= $initials ?></span></td>
                <td><strong><?= htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                <td class="d-none d-sm-table-cell text-muted" style="font-size:13px;"><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="d-none d-md-table-cell text-muted" style="font-size:13px;"><?= $u['phone'] ? htmlspecialchars($u['phone'], ENT_QUOTES, 'UTF-8') : '—' ?></td>
                <td><span class="role-badge role-<?= htmlspecialchars($u['role'], ENT_QUOTES) ?>"><?= ucfirst(htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8')) ?></span></td>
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
            </tbody>
          </table>
          <div id="noUserFound" class="text-center py-4 text-muted"><p class="mb-0">No matching users found.</p></div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div><!-- /.container-fluid -->

<script>
function filterUsers(q) {
  q = q.toLowerCase().trim();
  var rows = document.querySelectorAll('#userTableBody .user-row');
  var v = 0;
  rows.forEach(function(r) {
    var ok = !q || r.dataset.name.includes(q) || r.dataset.email.includes(q);
    r.style.display = ok ? '' : 'none';
    if (ok) v++;
  });
  document.getElementById('noUserFound').style.display = v === 0 ? 'block' : 'none';
}
</script>

<?php include 'footer.php'; ?>
