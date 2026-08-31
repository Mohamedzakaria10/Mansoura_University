<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept_id = !empty($_POST['department_id']) ? $_POST['department_id'] : null;
    $doc_id = !empty($_POST['doctor_id']) ? $_POST['doctor_id'] : null;

    $stmt = $conn->prepare("INSERT INTO students (name, email, phone, department_id, doctor_id) VALUES (:name, :email, :phone, :dept_id, :doc_id)");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'dept_id' => $dept_id,
        'doc_id' => $doc_id
    ]);

    header("Location: list_student.php");
    exit;
}

require_once '../includes/header.php';

$departments = $conn->query("SELECT * FROM departments")->fetchAll();
$doctors = $conn->query("SELECT * FROM doctors")->fetchAll();
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Add New Student</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Advisor Doctor</label>
                <select name="doctor_id" class="form-select">
                    <option value="">Select Doctor</option>
                    <?php foreach ($doctors as $doc): ?>
                        <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_student.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Student</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>