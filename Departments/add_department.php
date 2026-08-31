<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (:name)");
        $stmt->execute(['name' => $name]);
    }

    header("Location: list_department.php");
    exit;
}

require_once '../includes/header.php';
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Add New Department</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Department Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Computer Science" required>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="list_department.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save Department</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>