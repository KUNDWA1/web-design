<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';
$date = date('Y-m-d');

$students = $conn->query("SELECT * FROM students");

$attendance_saved = false;
$present_count = 0;
$absent_count = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['attendance'] as $student_id => $status) {
        // ✅ Delete previous attendance entry for this student on the same date
        $delete = $conn->prepare("DELETE FROM attendance WHERE student_id = ? AND date = ?");
        $delete->bind_param("ss", $student_id, $date);
        $delete->execute();

        // ✅ Insert the latest attendance status
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $student_id, $date, $status);
        $stmt->execute();
    }

    $attendance_saved = true;

    // ✅ Count today's attendance summary
    $result = $conn->query("SELECT status, COUNT(*) as count FROM attendance WHERE date = '$date' GROUP BY status");
    while ($row = $result->fetch_assoc()) {
        if ($row['status'] === 'Present') {
            $present_count = $row['count'];
        } elseif ($row['status'] === 'Absent') {
            $absent_count = $row['count'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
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
    <h2>Mark Attendance - <?= $date ?></h2>

    <?php if (!$attendance_saved): ?>
    <form method="post">
        <table>
            <tr><th>Student Name</th><th>Status</th></tr>
            <?php while ($row = $students->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <input type="radio" name="attendance[<?= $row['id'] ?>]" value="Present" required> Present
                        <input type="radio" name="attendance[<?= $row['id'] ?>]" value="Absent"> Absent
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <button type="submit">Save Attendance</button>
    </form>
    <?php else: ?>
        <p class="success">Attendance saved successfully.</p>
        <div class="attendance-summary">
            <p><strong>Present today:</strong> <?= $present_count ?></p><br><br>
            <p><strong>Absent today:</strong> <?= $absent_count ?></p><br><br>
            <form method="get" action="dashboard.php">
                <button type="submit">Done</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<script src="script.js"></script>
</body>
</html>
