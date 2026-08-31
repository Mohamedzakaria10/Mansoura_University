<?php
require_once '../config/db.php';
require_once '../includes/header.php';

$search = $_GET['search'] ?? '';

$query = "
    SELECT 
        s.id,
        s.name,
        s.email,
        s.phone,
        d.name AS department_name,
        doc.name AS doctor_name,
        COALESCE(GROUP_CONCAT(c.name SEPARATOR ', '), 'No Courses') AS courses
    FROM students s
    LEFT JOIN departments d ON s.department_id = d.id
    LEFT JOIN doctors doc ON s.doctor_id = doc.id
    LEFT JOIN students_courses sc ON s.id = sc.student_id
    LEFT JOIN courses c ON sc.course_id = c.id
";

if (!empty($search)) {
    $query .= " WHERE s.name LIKE :search OR s.email LIKE :search";
}

$query .= " GROUP BY s.id ORDER BY s.id ASC";

$stmt = $conn->prepare($query);
if (!empty($search)) {
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt->execute();
}
$students = $stmt->fetchAll();
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Our Students</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form class="d-flex gap-2" method="GET" style="max-width: 400px;">
            <input type="text" name="search" class="form-control form-control-sm px-3" placeholder="Search student..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm px-3 text-nowrap">Search</button>
            <a href="list_student.php" class="btn btn-secondary btn-sm px-3 text-nowrap">Show All</a>
        </form>
        <a href="add_student.php" class="btn btn-primary btn-sm px-3 shadow-sm">+ Add Student</a>
    </div>

    <div class="table-responsive shadow-sm bg-white rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Doctor</th>
                    <th>Courses</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= $student['id'] ?></td>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['phone']) ?></td>
                            <td><?= htmlspecialchars($student['department_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($student['doctor_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($student['courses']) ?></td>
                            <td class="text-center">
                                <a href="delete_student.php?id=<?= $student['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>