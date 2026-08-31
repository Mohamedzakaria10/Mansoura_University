<?php
require_once '../config/db.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';

$query = "SELECT * FROM employees";

if (!empty($search)) {
    $query .= " WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search";
}

$query .= " ORDER BY id ASC";

$stmt = $conn->prepare($query);
if (!empty($search)) {
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt->execute();
}
$employees = $stmt->fetchAll();
?>

<div class="container my-5">
    <h1 class="text-center mb-4 page-title">Employees Management</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form class="d-flex gap-2" method="GET" style="max-width: 400px;">
            <input type="text" name="search" class="form-control form-control-sm px-3" placeholder="Search employee..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm px-3 text-nowrap">Search</button>
            <a href="list_employee.php" class="btn btn-secondary btn-sm px-3 text-nowrap">Show All</a>
        </form>
        <a href="add_employee.php" class="btn btn-primary btn-sm px-3 shadow-sm">+ Add Employee</a>
    </div>

    <div class="table-responsive shadow-sm bg-white rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Salary</th>
                    <th>Phone</th>
                    <th class="text-center" style="width: 20%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($employees) > 0): ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?= $employee['id'] ?></td>
                            <td><?= htmlspecialchars($employee['name']) ?></td>
                            <td><?= htmlspecialchars($employee['email'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($employee['salary']) ?> EGP</td>
                            <td><?= htmlspecialchars($employee['phone'] ?? 'N/A') ?></td>
                            <td class="text-center">
                                <a href="delete_employee.php?id=<?= $employee['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                                <a href="edit_employee.php?id=<?= $employee['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">No employees found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>