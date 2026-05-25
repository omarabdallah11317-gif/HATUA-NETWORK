<?php 
include 'db.php';
$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM courses WHERE id=$id");
$c = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Content | Hatua Network</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="padding: 20px;">
    <div class="container-main" style="text-align:center;">
        <h2><?php echo $c['title']; ?></h2>
        <p>Code: <?php echo $c['course_code']; ?></p>
        <hr>
        <?php if($c['file_type'] == 'pdf'): ?>
            <iframe src="<?php echo $c['file_path']; ?>" width="100%" height="600px"></iframe>
        <?php else: ?>
            <img src="<?php echo $c['file_path']; ?>" style="max-width:100%; border-radius: 10px;">
        <?php endif; ?>
        <br>
        <a href="dashboard.php" class="btn btn-success mt-3" style="text-decoration:none; display:inline-block;">Back to Dashboard</a>
    </div>
</body>
</html>