<?php
include 'db.php';
session_start();

if($_SESSION['role'] == 'student') {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['add'])) {
    $t = mysqli_real_escape_string($conn, $_POST['title']);
    $c = mysqli_real_escape_string($conn, $_POST['code']);
    $l = $_SESSION['user'];

    foreach ($_FILES['media']['name'] as $k => $v) {
        if ($_FILES['media']['error'][$k] == 0) {
            $f_name = time() . "_" . $_FILES['media']['name'][$k];
            $f_path = "uploads/" . $f_name;
            $f_type = strtolower(pathinfo($f_name, PATHINFO_EXTENSION));

            if (move_uploaded_file($_FILES['media']['tmp_name'][$k], $f_path)) {
                mysqli_query($conn, "INSERT INTO courses (title, course_code, lecturer_name, file_path, file_type) 
                                     VALUES ('$t','$c','$l','$f_path','$f_type')");
            }
        }
    }
    header("Location: dashboard.php?msg=Course Saved Successfully");
    exit();
}

if (isset($_POST['update_course'])) {
    $id = mysqli_real_escape_string($conn, $_POST['course_id']);
    $t = mysqli_real_escape_string($conn, $_POST['title']);
    $c = mysqli_real_escape_string($conn, $_POST['code']);

    mysqli_query($conn, "UPDATE courses SET title='$t', course_code='$c' WHERE id=$id");
    header("Location: dashboard.php?msg=Course Updated Successfully");
    exit();
}

if (isset($_GET['delete_course'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_course']);
    
    $res = mysqli_query($conn, "SELECT file_path FROM courses WHERE id=$id");
    $file_data = mysqli_fetch_assoc($res);
    
    if ($file_data) {
        if (file_exists($file_data['file_path'])) {
            unlink($file_data['file_path']);
        }
    }

    mysqli_query($conn, "DELETE FROM courses WHERE id=$id");
    header("Location: dashboard.php?msg=Course Deleted Successfully");
    exit();
}
?>