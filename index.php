<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body"> 
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if (!empty($_GET['error'])) echo "<p class='error'>{$_GET['error']}</p>"; ?>
        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login As Lecture</button><br>
            <a href="permission.php" class="button">Login As Student</a>
        </form>
    </div>
    <script src="script.js"></script>
    
</body>
</html>