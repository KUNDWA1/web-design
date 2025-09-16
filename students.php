<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';

// ✅ Handle delete request
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = '$id'");
    // ✅ Add this query parameter to show the message
    header("Location: students.php?deleted=1");
    exit;
}

// ✅ Handle update request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $old_id = mysqli_real_escape_string($conn, $_POST['old_id']);
    $new_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $class = mysqli_real_escape_string($conn, trim($_POST['class']));

    if (!empty($name) && !empty($new_id)) {
        $conn->query("UPDATE students SET id='$new_id', name='$name', class='$class' WHERE id='$old_id'");
        $conn->query("UPDATE attendance SET student_id='$new_id' WHERE student_id='$old_id'");
        header("Location: students.php?updated=1");
        exit;
    }
}

// Fetch all students
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="logo">
        <img src="auca.png" alt="University of Central Africa Logo" class="logo-image">
    </a>
    <div class="menu-toggle">&#9776;</div>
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
    <h2>Registered Students</h2>

    <?php if (isset($_GET['updated'])): ?>
        <p style="color: green;">Student updated successfully!</p>
    <?php endif; ?>

    <!-- ✅ Add this section to display delete success -->
    <?php if (isset($_GET['deleted'])): ?>
        <p style="color: green;">Student deleted successfully!</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Class</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $students->fetch_assoc()): ?>
                <tr>
                    <form method="post">
                        <td>
                            <input type="text" name="student_id" value="<?= htmlspecialchars($row['id']) ?>" required>
                            <input type="hidden" name="old_id" value="<?= htmlspecialchars($row['id']) ?>">
                        </td>
                        <td>
                            <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                        </td>
                        <td>
                            <input type="text" name="class" value="<?= htmlspecialchars($row['class']) ?>">
                        </td>
                        <td>
                            <button type="submit" name="update">Update</button>
                            <a href="?delete=<?= urlencode($row['id']) ?>" onclick="return confirm('Do you want to Delete this student?')" class="delete-btn">Delete</a>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="script.js"></script>
</body>
</html>
