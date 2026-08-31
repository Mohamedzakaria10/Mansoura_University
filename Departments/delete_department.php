<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: list_department.php");
exit;
?>