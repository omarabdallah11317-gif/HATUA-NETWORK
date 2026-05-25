<?php 
include 'db.php'; 
session_start(); 
if(!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | HATUA NETWORK</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu-bar">
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        
        <?php if($_SESSION['role'] == 'admin'): ?>
            <li><a href="admin_users.php" style="color: Gold;"><i class="fas fa-users-cog"></i> Manage Users</a></li>
        <?php endif; ?>

        <li>
            <a href="#"><i class="fas fa-book"></i> Courses</a>
            <div class="sub-menu-1">
                <ul>
                    <?php
                    $menu_courses = mysqli_query($conn, "SELECT DISTINCT course_code, title FROM courses");
                    if(mysqli_num_rows($menu_courses) > 0) {
                        while($m_course = mysqli_fetch_assoc($menu_courses)) {
                            echo "<li><a href='#' onclick='showFiles(\"{$m_course['course_code']}\")'>{$m_course['title']}</a></li>";
                        }
                    } else {
                        echo "<li><a href='#'>No Courses Found</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </li>
        <li>
            <a href="#"><i class="fas fa-user"></i> Account</a>
            <div class="sub-menu-1">
                <ul>
                    <li><a href="#" onclick="show('profile-sec')">My Profile</a></li>
                    <li><a href="logout.php" style="color: IndianRed;">Logout</a></li>
                </ul>
            </div>
        </li>
    </ul>
</div>

<div class="container-main">
    <div class="mb-5">
        <h1 style="color: SlateBlue; font-weight: bold; letter-spacing: 1px;">WELCOME TO HATUA NETWORK</h1>
        <h4 class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h4>
        <hr>
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
    </div>

    <div id="courses-sec" class="section-content active">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: DarkSlateGray;">Learning Materials</h2>
            <div style="width: 300px;">
                <input type="text" id="courseSearch" class="form-control" placeholder="Search courses..." onkeyup="filterCourses()">
            </div>
        </div>

        <?php if($_SESSION['role'] != 'student'): ?>
            <div class="card p-3 mb-4" style="background-color: GhostWhite; border: 1px solid LightGray;">
                <h5>Add New Course Material</h5>
                <form action="manage.php" method="POST" enctype="multipart/form-data" class="form-inline">
                    <input type="text" name="title" class="form-control m-1" placeholder="Material Title" required>
                    <input type="text" name="code" class="form-control m-1" placeholder="Course Code" required>
                    <input type="file" name="media[]" class="form-control m-1" multiple required>
                    <button type="submit" name="add" class="btn btn-success">Save Course</button>
                </form>
            </div>
        <?php endif; ?>

        <div id="course-list-view">
            <div class="list-group" id="courseList">
                <?php
                $course_names = mysqli_query($conn, "SELECT DISTINCT course_code, title FROM courses");
                while($course = mysqli_fetch_assoc($course_names)) {
                    echo "<button type='button' class='list-group-item list-group-item-action d-flex justify-content-between align-items-center' 
                                  onclick='showFiles(\"{$course['course_code']}\")' 
                                  style='color: DodgerBlue; font-weight: 600;'>
                                <span><i class='fas fa-folder-open mr-2'></i> {$course['course_code']} - {$course['title']}</span>
                                <i class='fas fa-chevron-right'></i>
                              </button>";
                }
                ?>
            </div>
            <div id="noResults" class="text-center mt-3" style="display: none;">
                <p class="text-muted"><i class="fas fa-search mb-2"></i><br>No courses match your search.</p>
            </div>
        </div>

        <div id="file-list-view" style="display: none;">
            <button class="btn btn-sm btn-secondary mb-3" onclick="backToCourses()">
                <i class="fas fa-arrow-left"></i> Back to All Courses
            </button>
            <h5 id="selected-course-title" class="mb-3" style="color: SlateBlue; font-weight: bold;"></h5>
            
            <table class="table table-hover">
                <thead style="background-color: SlateBlue; color: White;">
                    <tr>
                        <th>Resource Name</th>
                        <th>Lecturer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="fileTable">
                    <?php
                    $all_files = mysqli_query($conn, "SELECT * FROM courses");
                    while($f = mysqli_fetch_assoc($all_files)) {
                        echo "<tr class='file-row' data-code='{$f['course_code']}' style='display:none;'>
                                <td>{$f['title']}</td>
                                <td>{$f['lecturer_name']}</td>
                                <td>
                                    <div class='btn-group'>
                                        <a href='view.php?id={$f['id']}' class='btn btn-sm btn-info'>View</a>
                                        <a href='{$f['file_path']}' download='{$f['title']}' class='btn btn-sm btn-primary'>
                                            <i class='fas fa-download'></i>
                                        </a>";
                        
                        if($_SESSION['role'] != 'student') {
                            echo "<button class='btn btn-sm btn-warning' onclick='openEdit(\"{$f['id']}\", \"".addslashes($f['title'])."\", \"{$f['course_code']}\")'>
                                    <i class='fas fa-edit'></i>
                                  </button>
                                  <a href='manage.php?delete_course={$f['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Confirm Deletion?\")'>
                                    <i class='fas fa-trash'></i>
                                   </a>";
                        }
                        
                        echo "      </div>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="profile-sec" class="section-content">
        <h3 style="color: SlateBlue;">User Profile</h3>
        <hr>
        <div class="card p-4" style="background-color: GhostWhite;">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></p>
            <p><strong>Account Type:</strong> <?php echo ucfirst($_SESSION['role']); ?></p>
        </div>
    </div>
</div>

<div id="edit-box" style="display:none; position:fixed; top:50%; left:50%; transform: translate(-50%, -50%); background:white; padding:30px; border-radius:8px; box-shadow:0 0 20px rgba(0,0,0,0.2); border:2px solid SlateBlue; z-index:1000; width:400px;">
    <h4 style="color: SlateBlue;">Edit Material Info</h4>
    <form action="manage.php" method="POST">
        <input type="hidden" name="course_id" id="edit-id">
        <div class="form-group">
            <label>Material Title</label>
            <input type="text" name="title" id="edit-title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Course Code</label>
            <input type="text" name="code" id="edit-code" class="form-control" required>
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-box').style.display='none'">Cancel</button>
            <button type="submit" name="update_course" class="btn btn-success">Save Changes</button>
        </div>
    </form>
</div>

<script>
    function show(id){ 
        document.querySelectorAll('.section-content').forEach(s=>s.classList.remove('active')); 
        document.getElementById(id).classList.add('active'); 
    }

    function showFiles(courseCode) {
        document.getElementById('course-list-view').style.display = 'none';
        document.getElementById('file-list-view').style.display = 'block';
        document.getElementById('selected-course-title').innerText = "FILES FOR: " + courseCode;

        let rows = document.querySelectorAll('.file-row');
        rows.forEach(row => {
            row.style.display = (row.getAttribute('data-code') === courseCode) ? "" : "none";
        });
    }

    function backToCourses() {
        document.getElementById('course-list-view').style.display = 'block';
        document.getElementById('file-list-view').style.display = 'none';
    }

    function filterCourses() {
        let input = document.getElementById('courseSearch').value.toLowerCase();
        let items = document.querySelectorAll('#courseList button');
        let noResultsMsg = document.getElementById('noResults');
        let matchFound = false;

        items.forEach(item => {
            if (item.innerText.toLowerCase().includes(input)) {
                item.style.display = "";
                matchFound = true;
            } else {
                item.style.display = "none";
            }
        });

        if (matchFound) {
            noResultsMsg.style.display = "none";
        } else {
            noResultsMsg.style.display = "block";
        }
    }

    function openEdit(id, title, code) {
        document.getElementById('edit-box').style.display = 'block';
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-code').value = code;
    }
</script>
</body>
</html>