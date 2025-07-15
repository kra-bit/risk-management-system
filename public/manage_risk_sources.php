<?php
require_once __DIR__ .'/../app/includes/connect.php';
require_once __DIR__ . '/../app/auth/check_login.php';
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Risk Sources Page");

// Add Source
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $sql = "INSERT INTO risk_sources (name, description, created_by) VALUES (?, ?, ?)";
    sqlsrv_query($conn, $sql, [$name, $description, 'admin']);
    header("Location: manage_risk_sources.php");
    exit;
}

// Edit Source
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $sql = "UPDATE risk_sources SET name = ?, description = ? WHERE id = ?";
    sqlsrv_query($conn, $sql, [$name, $description, $id]);
    header("Location: manage_risk_sources.php");
    exit;
}

// Delete Source
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    sqlsrv_query($conn, "DELETE FROM risk_sources WHERE id = ?", [$id]);
    header("Location: manage_risk_sources.php");
    exit;
}

// Search filter
$search = $_GET['search'] ?? '';
$sources = [];
$search_sql = "SELECT * FROM risk_sources WHERE name LIKE ? OR description LIKE ?";
$stmt = sqlsrv_query($conn, $search_sql, ["%$search%", "%$search%"]);
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $sources[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Risk Sources</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: palegoldenrod;
        }
    </style>
</head>
<body class="container py-4">
<!--navbar-->
<?php if($_SESSION['role']=='analyst') {
    require_once __DIR__ . '/../app/includes/dashboard_nav.php'; 
   } else {
    require_once __DIR__ . '/../app/includes/navbar.php';
} ?>
<h2>Risk Source Management</h2>

<!-- Search Form -->
<form method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by name or description..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-outline-primary">Search</button>
        <a href="manage_risk_sources.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<!-- Add/Edit Form -->
<?php
$editing = false;
if (isset($_GET['edit'])) {
    $editing = true;
    $edit_id = $_GET['edit'];
    $edit_stmt = sqlsrv_query($conn, "SELECT * FROM risk_sources WHERE id = ?", [$edit_id]);
    $edit_row = sqlsrv_fetch_array($edit_stmt, SQLSRV_FETCH_ASSOC);
    if (!$edit_row) {
        echo "<div class='alert alert-danger'>Invalid Source ID</div>";
        $editing = false;
    }
}
?>

<form method="POST" class="border p-3 mb-4">
    <h4><?= $editing ? "Edit Risk Source" : "Add New Risk Source" ?></h4>
    <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">
    <?php endif; ?>
    <div class="mb-2">
        <input class="form-control" type="text" name="name" placeholder="Source Name" required value="<?= $editing ? htmlspecialchars($edit_row['name']) : '' ?>">
    </div>
    <div class="mb-2">
        <textarea class="form-control" name="description" placeholder="Description"><?= $editing ? htmlspecialchars($edit_row['description']) : '' ?></textarea>
    </div>
    <button type="submit" name="<?= $editing ? 'update' : 'add' ?>" class="btn btn-<?= $editing ? 'warning' : 'primary' ?>">
        <?= $editing ? 'Update Source' : 'Add Source' ?>
    </button>
    <?php if ($editing): ?>
        <a href="manage_risk_sources.php" class="btn btn-secondary ms-2">Cancel</a>
    <?php endif; ?>
</form>

<!-- Table -->
<h4>Existing Risk Sources</h4>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Created By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sources as $src): ?>
            <tr>
                <td><?= htmlspecialchars($src['name']) ?></td>
                <td><?= htmlspecialchars($src['description']) ?></td>
                <td><?= htmlspecialchars($src['created_by']) ?></td>
                <td>
                    <a href="?edit=<?= $src['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="?delete=<?= $src['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this source?')">🗑️ Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($sources)): ?>
            <tr><td colspan="4" class="text-center">No sources found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
