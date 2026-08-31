<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_employee.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $salary = trim($_POST['salary']);
    $phone = trim($_POST['phone']);

    if (!empty($name) && !empty($email) && !empty($salary)) {
        $check_stmt = $conn->prepare("SELECT id FROM employees WHERE email = :email AND id != :id");
        $check_stmt->execute(['email' => $email, 'id' => $id]);

        if ($check_stmt->fetch()) {
            $error = "This email is already in use by another employee!";
        } else {
            $update_stmt = $conn->prepare("UPDATE employees SET name = :name, email = :email, salary = :salary, phone = :phone WHERE id = :id");
            $update_stmt->execute([
                'name' => $name,
                'email' => $email,
                'salary' => $salary,
                'phone' => $phone,
                'id' => $id
            ]);

            header("Location: list_employee.php");
            exit;
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

require_once '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = :id");
$stmt->execute(['id' => $id]);
$employee = $stmt->fetch();

if (!$employee) {
    header("Location: list_employee.php");
    exit;
}
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Edit Employee</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Employee Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $employee['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? $employee['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Salary</label>
                <input type="number" step="0.01" name="salary" class="form-control" value="<?= htmlspecialchars($_POST['salary'] ?? $employee['salary']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? $employee['phone'] ?? '') ?>">
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_employee.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Employee</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>