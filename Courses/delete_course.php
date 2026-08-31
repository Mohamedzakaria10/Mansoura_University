<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $del_relations = $conn->prepare("DELETE FROM students_courses WHERE course_id = :id");
    $del_relations->execute(['id' => $id]);

    $stmt = $conn->prepare("DELETE FROM courses WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: list_course.php");
exit;
?>