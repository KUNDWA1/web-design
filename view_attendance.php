<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';

$date = date('Y-m-d');

// Total number of students
$total_students = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];

// Count of students who have attendance marked today (unique)
$attendance_today = $conn->query("SELECT COUNT(DISTINCT student_id) AS total FROM attendance WHERE date = '$date'")->fetch_assoc()['total'];

// Present / Absent counts
$present_count = 0;
$absent_count = 0;
$result = $conn->query("SELECT status, COUNT(*) as count FROM attendance WHERE date = '$date' GROUP BY status");
while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'Present') {
        $present_count = $row['count'];
    } elseif ($row['status'] === 'Absent') {
        $absent_count = $row['count'];
    }
}

// Attendance records with student names
$sql = "SELECT s.name, a.status, a.date 
        FROM students s 
        LEFT JOIN attendance a 
        ON s.id = a.student_id AND a.date = '$date'";
$students = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <style>
        /* Print Styles Inline (Optional) -->
        You can also add this to style.css */
        @media print {
            body * {
                visibility: hidden;
            }
            .container,
            .container * {
                visibility: visible;
            }
            .container {
                position: absolute;
                left: 0;
                top: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            th, td {
                padding: 8px;
                text-align: center;
                border: 1px solid #000;
            }

            th {
                background-color: #f2f2f2;
                font-weight: bold;
            }

            td[data-label="Status"] span {
                color: inherit !important;
            }
        }








        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f5;
            padding: 40px;
        }
        .container {
            width: 90%;
            max-width: 900px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .top-actions a {
            background-color: #3498db;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .top-actions a:hover {
            background-color: #2980b9;
        }
        .summary-boxes {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 5px solid #3498db;
            border-radius: 5px;
            font-size: 16px;
            line-height: 1.8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .present {
            color: green;
            font-weight: bold;
        }
        .absent {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-actions">
        <h2>Attendance Report for <?= date('F j, Y') ?></h2>
        <div>
            <a href="mark_attendance.php">➕ Add Attendance</a>
            <a href="register_student.php">➕ Add Student</a>
        </div>
    </div>

    <div class="summary-boxes">
        <p><strong>Total Students:</strong> <?= $total_students ?></p>
        <p><strong>Attendance Marked:</strong> <?= $attendance_today ?></p>
        <p><strong>Present:</strong> <?= $present_count ?></p>
        <p><strong>Absent:</strong> <?= $absent_count ?></p>
    </div>

    <table>
        <thead>
        <tr>
            <th>Student Name</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td class="<?= strtolower($row['status']) ?>">
                    <?= $row['status'] ?? 'Not Marked' ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
