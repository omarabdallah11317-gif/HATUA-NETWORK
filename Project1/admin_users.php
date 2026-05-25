<?php
include 'db.php';
session_start();
if($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}
if(isset($_GET['delete_user'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_user']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: admin_users.php?msg=User Removed Successfully");
    exit();
}
if(isset($_POST['register'])) {
    $raw_user = $_POST['username'];
    if (!ctype_alpha($raw_user)) { $error = "Username must contain only letters."; } 
    else {
        $user = mysqli_real_escape_string($conn, $raw_user);
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')");
            $msg = "User created successfully!";
        } else { $error = "Username already exists."; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | HATUA NETWORK</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body style="background-color: #f8f9fa;">
<nav class="navbar navbar-dark bg-dark mb-4"><a class="navbar-brand" href="dashboard.php">HATUA NETWORK ADMIN</a></nav>
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">Create New User</div>
                <div class="card-body">
                    <?php if(isset($msg)) echo "<div class='alert alert-success small'>$msg</div>"; ?>
                    <?php if(isset($error)) echo "<div class='alert alert-danger small'>$error</div>"; ?>
                    <form method="POST">
                        <div class="form-group"><label>Username (Letters Only)</label><input type="text" name="username" class="form-control" pattern="[A-Za-z]+" required></div>
                        <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                        <div class="form-group"><label>Role</label><select name="role" class="form-control"><option value="student">Student</option><option value="lecturer">Lecturer</option><option value="admin">Admin</option></select></div>
                        <button type="submit" name="register" class="btn btn-primary btn-block">Add User</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">System Users</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Username</th><th>Role</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM users");
                            while($row = mysqli_fetch_assoc($res)) {
                                echo "<tr><td>{$row['username']}</td><td>" . ucfirst($row['role']) . "</td><td class='text-center'>";
                                if($row['username'] != $_SESSION['user']) {
                                    echo "<a href='admin_users.php?delete_user={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Remove?\")'><i class='fas fa-user-minus'></i> Remove</a>";
                                } else { echo "<span class='badge badge-secondary'>Active</span>"; }
                                echo "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>