<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_id = mysqli_real_escape_string($conn, $_POST['old_id']);
    $new_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $class = mysqli_real_escape_string($conn, trim($_POST['class']));

    if (!empty($name) && !empty($new_id)) {
        $conn->query("UPDATE students SET id='$new_id', name='$name', class='$class' WHERE id='$old_id'");
        $conn->query("UPDATE attendance SET student_id='$new_id' WHERE student_id='$old_id'");
    }
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_id = mysqli_real_escape_string($conn, $_POST['old_id']);
    $new_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $class = mysqli_real_escape_string($conn, trim($_POST['class']));

    if (!empty($new_id) && !empty($name)) {
        // First update the students table
        $update_student = $conn->prepare("UPDATE students SET id=?, name=?, class=? WHERE id=?");
        $update_student->bind_param("ssss", $new_id, $name, $class, $old_id);
        $update_student->execute();

        // Then update attendance table to reflect the new ID
        if ($old_id !== $new_id) {
            $update_attendance = $conn->prepare("UPDATE attendance SET student_id=? WHERE student_id=?");
            $update_attendance->bind_param("ss", $new_id, $old_id);
            $update_attendance->execute();
        }

        header("Location: students.php?updated=1");
        exit();
    } else {
        echo "<script>alert('Student ID and Name are required.');</script>";
    }
}
?>

<?php if (isset($_GET['updated'])): ?>
    <div class="success-message">Student record updated successfully.</div>
<?php endif; ?>


