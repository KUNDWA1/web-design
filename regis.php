<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // For demo only

$sql = "insert into users(username,password) values ('$username','$password');";
$result = $conn->query($sql);

if ($result) {
   
    header("Location: dashboard.php");
} else {
    echo("error occured");
}
?>