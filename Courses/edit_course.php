<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_course.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $update_stmt = $conn->prepare("UPDATE courses SET name = :name WHERE id = :id");
        $update_stmt->execute([
            'name' => $name,
            'id' => $id
        ]);
    }

    header("Location: list_course.php");
    exit;
}

require_once '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM courses WHERE id = :id");
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: list_course.php");
    exit;
}
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Edit Course</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Course Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($course['name']) ?>" required>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_course.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Course</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>