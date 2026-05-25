<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | HATUA NETWORK</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh;">

<div class="container-main" style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px;">
    <h1 class="text-center mb-1" style="font-weight: bold; color: SlateBlue; letter-spacing: 2px;">HATUA NETWORK</h1>
    <p class="text-center text-muted mb-4">LEARNING MANAGEMENT SYSTEM</p>
    
    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger text-center">Invalid Credentials</div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="user" class="form-control" placeholder="Enter name" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="pass" class="form-control" placeholder="Enter password" required>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" name="login" class="btn btn-block" style="background-color: SlateBlue; color: white; font-weight: bold;">LOGIN</button>
    </form>
</div>

</body>
</html>