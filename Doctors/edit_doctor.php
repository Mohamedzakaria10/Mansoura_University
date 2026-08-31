<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_doctor.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept_id = !empty($_POST['department_id']) ? $_POST['department_id'] : null;

    $update_stmt = $conn->prepare("UPDATE doctors SET name = :name, email = :email, department_id = :dept_id WHERE id = :id");
    $update_stmt->execute([
        'name' => $name,
        'email' => $email,
        'dept_id' => $dept_id,
        'id' => $id
    ]);

    header("Location: list_doctor.php");
    exit;
}

require_once '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = :id");
$stmt->execute(['id' => $id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    header("Location: list_doctor.php");
    exit;
}

$departments = $conn->query("SELECT * FROM departments")->fetchAll();
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Edit Doctor</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($doctor['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($doctor['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $doctor['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_doctor.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Doctor</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>