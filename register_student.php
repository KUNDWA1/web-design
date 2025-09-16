<?php

include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);

    if (empty($name) || empty($student_id)) {
        $error = "Student ID and Name are required.";
    } else {
       try {
    $sql = "INSERT INTO students (id, name, class) VALUES ('$student_id', '$name', '$class')";
    mysqli_query($conn, $sql);
    $success = "✅ Student '$name' registered successfully!";
    $name = '';
    $class = '';
    $student_id = '';
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        $error = "⚠️ Student ID '$student_id' is already registered. Please use a unique ID.";
    } else {
        $error = "❌ Error registering student: " . $e->getMessage();
    }
}


    }
    
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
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
    <h2>Register New Student</h2>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php elseif ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="student_id">Student ID:</label>
        <input type="text" id="student_id" name="student_id" value="<?= htmlspecialchars($student_id ?? '') ?>" required>

        <label for="name">Student Name:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required>

        <label for="class">Class:</label><br>
            <select id="class" name="class" required>
                <option value="">--Select Class--</option>
                <option value="Software Engineering">Software Eng.</option>
                <option value="Networking Engineering">Networking Eng.</option>
                <option value="Information Management">Information Management</option>
            </select><br><br>


        <button type="submit">Register Student</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>