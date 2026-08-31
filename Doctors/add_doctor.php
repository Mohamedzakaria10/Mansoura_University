<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept_id = !empty($_POST['department_id']) ? $_POST['department_id'] : null;

    $stmt = $conn->prepare("INSERT INTO doctors (name, email, department_id) VALUES (:name, :email, :dept_id)");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'dept_id' => $dept_id
    ]);

    header("Location: list_doctor.php");
    exit;
}

require_once '../includes/header.php';
$departments = $conn->query("SELECT * FROM departments")->fetchAll();
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Add New Doctor</h2>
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
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_doctor.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Doctor</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>