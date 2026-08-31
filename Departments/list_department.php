<?php
require_once '../config/db.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';

$query = "SELECT * FROM departments";

if (!empty($search)) {
    $query .= " WHERE name LIKE :search";
}

$query .= " ORDER BY id ASC";

$stmt = $conn->prepare($query);
if (!empty($search)) {
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt->execute();
}
$departments = $stmt->fetchAll();
?>

<div class="container my-5">
    <h1 class="text-center mb-4 page-title">Departments Management</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form class="d-flex gap-2" method="GET" style="max-width: 400px;">
            <input type="text" name="search" class="form-control form-control-sm px-3" placeholder="Search department..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm px-3 text-nowrap">Search</button>
            <a href="list_department.php" class="btn btn-secondary btn-sm px-3 text-nowrap">Show All</a>
        </form>
        <a href="add_department.php" class="btn btn-primary btn-sm px-3 shadow-sm">+ Add Department</a>
    </div>

    <div class="table-responsive shadow-sm bg-white rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 15%;">ID</th>
                    <th>Department Name</th>
                    <th class="text-center" style="width: 20%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($departments) > 0): ?>
                    <?php foreach ($departments as $dept): ?>
                        <tr>
                            <td><?= $dept['id'] ?></td>
                            <td><?= htmlspecialchars($dept['name']) ?></td>
                            <td class="text-center">
                                <a href="delete_department.php?id=<?= $dept['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this department?')">Delete</a>
                                <a href="edit_department.php?id=<?= $dept['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center py-4">No departments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>