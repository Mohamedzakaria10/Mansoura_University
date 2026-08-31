<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_user.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username)) {
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = :username AND id != :id");
        $check_stmt->execute(['username' => $username, 'id' => $id]);

        if ($check_stmt->fetch()) {
            $error = "This username is already taken!";
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET username = :username, password = :password WHERE id = :id");
                $update_stmt->execute([
                    'username' => $username,
                    'password' => $hashed_password,
                    'id' => $id
                ]);
            } else {
                $update_stmt = $conn->prepare("UPDATE users SET username = :username WHERE id = :id");
                $update_stmt->execute([
                    'username' => $username,
                    'id' => $id
                ]);
            }

            header("Location: list_user.php");
            exit;
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

require_once '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: list_user.php");
    exit;
}
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <h2 class="text-center mb-4 text-primary">Edit User</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label font-weight-bold">Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? $user['username'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label font-weight-bold">New Password <small class="text-muted">(Leave empty to keep current)</small></label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="list_user.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update User</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>