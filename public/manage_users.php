<?php
require_once __DIR__ . '/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';
logAction("Viewed User Management Page");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = sqlsrv_query($conn, $sql, [$username, $password, $role]);
    $message = $stmt ? "✅ User added successfully." : "❌ Error: " . print_r(sqlsrv_errors(), true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $userId = $_POST['edit_user_id'];
    $username = $_POST['edit_username'];
    $role = $_POST['edit_role'];

    $sql = "UPDATE users SET username = ?, role = ? WHERE user_id = ?";
    $stmt = sqlsrv_query($conn, $sql, [$username, $role, $userId]);
    $message = $stmt ? "✅ User updated successfully." : "❌ Error: " . print_r(sqlsrv_errors(), true);
}

if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = sqlsrv_query($conn, $sql, [$userId]);
    $message = $stmt ? "🗑️ User deleted successfully." : "❌ Error: " . print_r(sqlsrv_errors(), true);
}

$result = sqlsrv_query($conn, "SELECT user_id, username, role FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users | ERMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../public/css/users.css">
</head>
<body>
  <!-- Include Navbar -->
<?php require_once __DIR__ .'/../app/includes/navbar.php'; ?>

<div class="container my-5">
  <h3 class="text-center text-primary mb-4">👥 User Management Portal</h3>

  <?php if (isset($message)): ?>
    <div class="alert <?= str_contains($message, '✅') || str_contains($message, '🗑️') ? 'alert-success' : 'alert-danger' ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <!-- Add User Form -->
  <div class="section-card mb-4">
    <form method="POST">
      <input type="hidden" name="add_user" value="1">
      <h5 class="section-header">➕ Add New User</h5>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="analyst">Analyst</option>
            <option value="viewer">Viewer</option>
          </select>
        </div>
      </div>
      <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary">💾 Add User</button>
      </div>
    </form>
  </div>

  <!-- Users Table -->
  <div class="section-card">
    <h5 class="section-header">📋 Existing Users</h5>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>Username</th>
            <th>Role</th>
            <th style="width: 160px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><?= htmlspecialchars($row['role']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        data-id="<?= $row['user_id'] ?>"
                        data-username="<?= htmlspecialchars($row['username']) ?>"
                        data-role="<?= $row['role'] ?>">✏️ Edit</button>
                <a href="?delete=<?= $row['user_id'] ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to delete this user?')">🗑️ Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="edit_user" value="1">
      <input type="hidden" name="edit_user_id" id="edit_user_id">
      <div class="modal-header">
        <h5 class="modal-title">✏️ Edit User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="edit_username" id="edit_username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select name="edit_role" id="edit_role" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="analyst">Analyst</option>
            <option value="viewer">Viewer</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">💾 Save Changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../public/js/users.js"></script>
</body>
</html>
