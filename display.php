<br><br>
<h3>Submitted Permission Requests</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Class</th>
        <th>Comment</th>
        <th>Proof File</th>
    </tr>

    <?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "attendance_system"; 
    
    
    // change this to your actual DB name

$conn = new mysqli($host, $user, $pass, $db);


    // Reconnect to fetch records
    $conn = new mysqli($host, $user, $pass, $db);
    $result = $conn->query("SELECT * FROM student_log ORDER BY id DESC");

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['student_id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['class']."</td>";
        echo "<td>".$row['comment']."</td>";
        echo "<td><a href='".$row['file']."'target='_blank'>View File</a></td>";
        echo "</tr>";
    }
    

    $conn->close();
    ?>
</table>
