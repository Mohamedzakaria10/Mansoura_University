<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: list_doctor.php");
exit;
?>