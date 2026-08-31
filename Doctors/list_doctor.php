<?php
require_once '../config/db.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';

$query = "
    SELECT 
        doc.id,
        doc.name,
        doc.email,
        d.name AS department_name
    FROM doctors doc
    LEFT JOIN departments d ON doc.department_id = d.id
";

if (!empty($search)) {
    $query .= " WHERE doc.name LIKE :search OR doc.email LIKE :search";
}

$query .= " ORDER BY doc.id ASC";

$stmt = $conn->prepare($query);
if (!empty($search)) {
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt->execute();
}
$doctors = $stmt->fetchAll();
?>

<div class="container my-5">
    <h1 class="text-center mb-4 page-title">Doctors Management</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form class="d-flex gap-2" method="GET" style="max-width: 400px;">
            <input type="text" name="search" class="form-control form-control-sm px-3" placeholder="Search doctor..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm px-3 text-nowrap">Search</button>
            <a href="list_doctor.php" class="btn btn-secondary btn-sm px-3 text-nowrap">Show All</a>
        </form>
        <a href="add_doctor.php" class="btn btn-primary btn-sm px-3 shadow-sm">+ Add Doctor</a>
    </div>

    <div class="table-responsive shadow-sm bg-white rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($doctors) > 0): ?>
                    <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td><?= $doc['id'] ?></td>
                            <td><?= htmlspecialchars($doc['name']) ?></td>
                            <td><?= htmlspecialchars($doc['email']) ?></td>
                            <td><?= htmlspecialchars($doc['department_name'] ?? 'N/A') ?></td>
                            <td class="text-center">
                                <a href="delete_doctor.php?id=<?= $doc['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <a href="edit_doctor.php?id=<?= $doc['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">No doctors found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>