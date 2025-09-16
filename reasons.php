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
        <a href="mark_attendance.php">Reasons</a>
        <a href="view_attendance.php">Ask Permission</a>
    </div>
</div>