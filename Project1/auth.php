<?php
include 'db.php';
session_start();

if (isset($_POST['register'])) {
    $u = mysqli_real_escape_string($conn, $_POST['user']);
    $p = mysqli_real_escape_string($conn, $_POST['pass']);
    $r = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$u', '$p', '$r')");
    header("Location: index.php?msg=Success");
}

if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['user']);
    $p = mysqli_real_escape_string($conn, $_POST['pass']);
    $r = $_POST['role'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p' AND role='$r'");
    
    if (mysqli_num_rows($res) > 0) {
        $_SESSION['user'] = $u; 
        $_SESSION['role'] = $r;
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=Invalid");
    }
}
?>