<?php
session_start();
session_unset();  // remove all session variables
session_destroy(); // destroy the session

// Redirect to login page (change the path if needed)
header("Location: index.php");
exit();
?>
