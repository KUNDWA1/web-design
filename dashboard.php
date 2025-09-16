<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';

$student_count = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM students");
if ($row = $result->fetch_assoc()) {
    $student_count = $row['total'];
}

$attendance_count = 0;
$today = date("Y-m-d");
$result = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE date = '$today'");
if ($row = $result->fetch_assoc()) {
    $attendance_count = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="logo">
        <img src="auca.png" alt="University of Central Africa Logo" class="logo-image">
    </a>
    <div class="menu-toggle">&#9776;</div> <!-- Hamburger Icon -->
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="register_student.php">Register Student</a></li>
        <li><a href="students.php">Student List</a></li>
        <li><a href="mark_attendance.php">Mark Attendance</a></li>
        <li><a href="display.php">View Student-Reasons</a></li>
        <li><a href="view_attendance.php">View Reports</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h1>Attendance System Dashboard</h1>

    <div class="dashboard">
        <div class="card">
            <h3><?= $student_count ?></h3>
            <p>Total Students</p>
        </div>

        <div class="card">
            <h3><?= $attendance_count ?></h3>
            <p>Today's Attendance</p>
        </div>
    </div>

    <div class="actions">
        <a href="register_student.php">Register Student</a>
        <a href="mark_attendance.php">Mark Attendance</a>
        <a href="view_attendance.php">View Reports</a>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>