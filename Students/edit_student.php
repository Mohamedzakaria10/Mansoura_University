<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_student.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept_id = !empty($_POST['department_id']) ? $_POST['department_id'] : null;
    $doc_id = !empty($_POST['doctor_id']) ? $_POST['doctor_id'] : null;

    $update_stmt = $conn->prepare("UPDATE students SET name = :name, email = :email, phone = :phone, department_id = :dept_id, doctor_id = :doc_id WHERE id = :id");
    $update_stmt->execute([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'dept_id' => $dept_id,
        'doc_id' => $doc_id,
        'id' => $id
    ]);

    header("Location: list_student.php");
    exit;
}

require_once '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: list_student.php");
    exit;
}

$departments = $conn->query("SELECT * FROM departments")->fetchAll();
$doctors = $conn->query("SELECT * FROM doctors")->fetchAll();
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Edit Student</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student['phone']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $dept['id'] == $student['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Advisor Doctor</label>
                <select name="doctor_id" class="form-select">
                    <option value="">Select Doctor</option>
                    <?php foreach ($doctors as $doc): ?>
                        <option value="<?= $doc['id'] ?>" <?= $doc['id'] == $student['doctor_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($doc['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_student.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Student</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>