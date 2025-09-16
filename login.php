<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // For demo only

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['loggedin'] = true;
    header("Location: dashboard.php");
} else {
    header("Location: index.php?error=Invalid credentials");
}
?>