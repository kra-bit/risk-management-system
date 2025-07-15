<?php
// DB connection
 require_once __DIR__ . '/../app/includes/connect.php';
 require_once __DIR__ . '/../app/auth/check_login.php';
 require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Manage Categories Page");

// Add Category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $parent_id = $_POST['parent_id'] ?: null;

    $sql = "INSERT INTO risk_categories (name, description, parent_id, created_by) VALUES (?, ?, ?, ?)";
    $params = [$name, $description, $parent_id, 'admin'];
    sqlsrv_query($conn, $sql, $params);
    header("Location: manage_risk_categories.php");
    exit;
}

// Edit Category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $parent_id = $_POST['parent_id'] ?: null;

    $sql = "UPDATE risk_categories SET name = ?, description = ?, parent_id = ? WHERE id = ?";
    $params = [$name, $description, $parent_id, $id];
    sqlsrv_query($conn, $sql, $params);
    header("Location: manage_risk_categories.php");
    exit;
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM risk_categories WHERE id = ?";
    sqlsrv_query($conn, $sql, [$id]);
    header("Location: manage_risk_categories.php");
    exit;
}

// Fetch categories
$categories = [];
$stmt = sqlsrv_query($conn, "SELECT * FROM risk_categories");
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $categories[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Risk Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="../public/css/categories.css">
</head>
<body class="container py-4">
  <!-- Include Navbar -->
<?php require_once __DIR__ .'/../app/includes/navbar.php'; ?>

<h2>Risk Category Management</h2>

<!-- Add New Category -->
<form method="POST" class="mb-4 border p-3 bg-light">
    <h4>Add New Category</h4>
    <div class="mb-2">
        <input class="form-control" type="text" name="name" placeholder="Category Name" required>
    </div>
    <div class="mb-2">
        <textarea class="form-control" name="description" placeholder="Description" required></textarea>
    </div>
    <div class="mb-2">
        <select name="parent_id" class="form-select">
            <option value="">-- Parent Category (optional) --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars((string) $cat['id']) ?>">
                    <?= htmlspecialchars($cat['name'] ?? '') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" name="add" class="btn btn-primary">Add Category</button>
</form>

<!-- Existing Categories Table -->
<h4>Existing Categories</h4>
<!-- 🔍 Search bar -->
<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="Search categories...">
</div>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Parent</th>
            <th>Created By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['name'] ?? '') ?></td>
            <td><?= htmlspecialchars($cat['description'] ?? '') ?></td>
            <td>
                <?php
                $parent = '';
                foreach ($categories as $p) {
                    if ($p['id'] == $cat['parent_id']) {
                        $parent = $p['name'];
                        break;
                    }
                }
                echo htmlspecialchars($parent ?? '');
                ?>
            </td>
            <td><?= htmlspecialchars($cat['created_by'] ?? '') ?></td>
            <td>
                <button 
                    class="btn btn-warning btn-sm edit-btn"
                    data-id="<?= $cat['id'] ?>"
                    data-name="<?= htmlspecialchars($cat['name'] ?? '') ?>"
                    data-description="<?= htmlspecialchars($cat['description'] ?? '') ?>"
                    data-parent="<?= htmlspecialchars((string) $cat['parent_id']) ?>"
                >
                    ✏️ Edit
                </button>
                <a href="?delete=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?')">🗑️ Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Edit Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <div class="mb-2">
                <label>Category Name</label>
                <input type="text" class="form-control" name="name" id="edit-name" required>
            </div>
            <div class="mb-2">
                <label>Description</label>
                <textarea class="form-control" name="description" id="edit-description" required></textarea>
            </div>
            <div class="mb-2">
                <label>Parent Category</label>
                <select name="parent_id" class="form-select" id="edit-parent">
                    <option value="">-- None --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars((string) $cat['id']) ?>">
                            <?= htmlspecialchars($cat['name'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="edit" class="btn btn-success">Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../public/js/categories.js"></script>

</body>
</html>
