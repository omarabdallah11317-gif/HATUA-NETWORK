<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: dashboard.php");[cite: 10]
    exit();
}

if (isset($_POST['save_profile'])) {
    $user_name = $_SESSION['user'];[cite: 10]
    $dept = mysqli_real_escape_string($conn, $_POST['dept']);
    $hours = mysqli_real_escape_string($conn, $_POST['hours']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);

    $query = "UPDATE users SET department = '$dept', office_hours = '$hours', bio = '$bio' WHERE name = '$user_name'";
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php?status=success");
    }
}
?>