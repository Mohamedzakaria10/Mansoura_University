<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<?php
$current_page = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-body: #f3f4f6;
            --navbar-bg: #0f172a;
            --primary-accent: #0284c7;
            --primary-hover: #0369a1;
            --secondary-btn: #64748b;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
        }

        .navbar-custom {
            background-color: var(--navbar-bg);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }
        
        .navbar-custom .navbar-brand {
            font-weight: 700;
            color: #f8fafc !important;
        }

        .navbar-custom .nav-link {
            color: #94a3b8 !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.25s ease-in-out !important;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #ffffff !important;
            background-color: #0284c7 !important;
            font-weight: 600;
        }

        h1.page-title {
            color: #0f172a;
            font-weight: 700;
        }

        .btn-primary {
            background-color: var(--primary-accent) !important;
            border-color: var(--primary-accent) !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }

        .btn-secondary {
            background-color: var(--secondary-btn) !important;
            border-color: var(--secondary-btn) !important;
        }

        .btn-danger {
            background-color: #ef4444 !important;
            border-color: #ef4444 !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4 sticky-top">
    <a class="navbar-brand" href="#"><i class="fa-solid fa-graduation-cap me-2 text-info"></i>MyU</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3 gap-2">
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'index.php') !== false || substr($current_page, -1) == '1' || substr($current_page, -1) == '/') ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Doctors') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Doctors/list_doctor.php">Doctors</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Students') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Students/list_student.php">Students</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Employees') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Employees/list_employee.php">Employees</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Departments') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Departments/list_department.php">Departments</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Courses') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Courses/list_course.php">Courses</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (stripos($current_page, 'Users') !== false) ? 'active' : '' ?>" href="/NTI_Summer_Training/project_1/Users/list_user.php">Users</a>
            </li>
        </ul>
        <form action="/NTI_Summer_Training/project_1/logout.php" method="POST" class="d-inline">
            <button type="submit" class="btn btn-danger btn-sm">Log out </button>
        </form>
    </div>
</nav>