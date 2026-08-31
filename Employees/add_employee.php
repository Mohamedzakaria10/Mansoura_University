<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $salary = trim($_POST['salary']);
    $phone = trim($_POST['phone']);

    if (!empty($name) && !empty($email) && !empty($salary)) {
        $stmt = $conn->prepare("INSERT INTO employees (name, email, salary, phone) VALUES (:name, :email, :salary, :phone)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'salary' => $salary,
            'phone' => $phone
        ]);
    }

    header("Location: list_employee.php");
    exit;
}

require_once '../includes/header.php';
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Add New Employee</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Employee Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Ahmed Ali" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="e.g. ahmed@example.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Salary</label>
                <input type="number" step="0.01" name="salary" class="form-control" placeholder="e.g. 5000" required>
            </div>
            <div class="mb-3">
                <label class="form-label font-weight-bold">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="e.g. 01012345678">
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_employee.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Employee</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>