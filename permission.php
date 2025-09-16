<?php
// Connect to DB
$host = "localhost";
$user = "root";
$pass = "";
$db = "attendance_system";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $comment = $_POST['comment'];

    // ✅ Check if uploads folder exists
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }

    // ✅ File upload handling
    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_path = "uploads/" . basename($file_name);

    if (move_uploaded_file($file_tmp, $file_path)) {
        // ✅ Store file path in DB
        $stmt = $conn->prepare("INSERT INTO student_log (student_id, name, class, comment, file) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $student_id, $name, $class, $comment, $file_path);

        if ($stmt->execute()) {
            echo "<script>alert('Sent Successfully!');</script>";
        } else {
            echo "<script>alert('Error inserting student');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('File upload failed.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style2.css">
    <title>Add Student</title>
</head>
<body>
    <center>
        <h2>Student Permission Form</h2>
        <!-- ✅ You MUST add enctype for file uploads -->
        <form method="POST" enctype="multipart/form-data">
            <label for="student_id">Student ID:</label><br>
            <input type="text" id="student_id" name="student_id" required><br><br>

            <label for="name">Student Name:</label><br>
            <input type="text" id="name" name="name" required><br><br>

            <label for="class">Class:</label><br>
            <select id="class" name="class" required>
                <option value="">--Select Class--</option>
                <option value="Software Engineering">Software Eng.</option>
                <option value="Networking Engineering">Networking Eng.</option>
                <option value="Information Management">Information Management</option>
            </select><br><br>

            <label for="comment">Ask For Permission:</label><br>
            <textarea id="comment" name="comment" rows="4" cols="30" required></textarea><br><br>

            <label for="file">Absence Reasons (PDF, DOC, JPG...):</label><br>
            <input type="file" name="file" required><br><br>

            <button type="submit">Send</button>
        </form>
    </center>
</body>
</html>
