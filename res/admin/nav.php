<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>AttendAra - Admin Site</title>
    <link rel="stylesheet" href="res/admin/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@24,400,0,0" />
    
</head>
<body>
    <div class="container">
        <!-- aside section start -->
        <aside>

            <!-- start Top -->
            <div class="top">
                <div class="logo">
                    <h2><span class="primary">A</span>ttend<span class="primary">A</span>ra</h2>
                </div>
                <div class="close" id="close_btn">
                    <span class="material-symbols-sharp"> close </span>
                </div>
            </div>
            <!-- end Top -->

            <!--  -->
            <div class="sidebar">
                <a href="adminDashboard.php" id="dashboard" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminDashboard" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">grid_view</span>
                    <h3>Dashboard</h3>
                </a>

                <a href="adminAdminView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminAdmin" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">person_outline</span>
                    <h3>Administrators</h3>
                </a>
                
                <a href="adminTeacherView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminTeacher" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">person_book</span>
                    <h3>Teachers</h3>
                </a>

                <a href="adminStudentView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminStudent" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">school</span>
                    <h3>Students</h3>
                </a>

                <a href="adminSemesterView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminSemester" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">cast_for_education</span>
                    <h3>Semester</h3>
                </a>
                
                <a href="adminSubjectView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminSubject" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">book_2</span>
                    <h3>Subjects</h3>
                </a>
                
                <a href="adminClassView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminClass" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">book_3</span>
                    <h3>Classes</h3>
                </a>

                <a href="adminEnrollmentView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminEnrollment" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">assignment_add</span>
                    <h3>Enrollments</h3>
                </a>
                
                <a href="adminAttendance.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminAttendance" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">assignment</span>
                    <h3>Attendances</h3>
                </a>
                
                <a href="adminNotification.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "adminNotification" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">notifications_active</span>
                    <h3>Notification</h3>
                    <span data-notificationrole="admin" data-notificationroleid="<?php echo $_SESSION["activeID"] ?>" class="noti_count" id="noti_count"></span>
                </a>
                
                <a href="logout.php" onclick="return confirm('Are you sure to logout?');" >
                    <span class="material-symbols-sharp">logout</span>
                    <h3>Logout</h3>
                </a>
                
            </div>
        </aside>
        <!-- aside section end -->
        <div class="contentContainer">
            <nav>
                <div class="title">
                    <button id="menu_bar">
                            <span class="material-symbols-sharp">menu</span>
                        </button>
                    <h1><?php echo $_SESSION["activeTitle"] ?></h1>
                    <!-- <div class="date">
                        <input type="date" name="" id="">
                    </div> -->
                </div>

                <div class="top">

                        <div class="theme-toggler">
                            <span class="material-symbols-sharp active" id="lightIcon">light_mode</span>
                            <span class="material-symbols-sharp">dark_mode</span>
                        </div>

                        <div class="profile">
                            <div class="info">
                                <p><b><?php echo $_SESSION["activeName"] ?></b></p>
                                <p><?php echo $_SESSION["activeRole"] ?></p>
                                <small class="text-muted"></small>
                            </div>

                            <div class="profile-photo">
                                <?php 
                                    echo "<img src='res/images/admin/".$_SESSION['activeID']."/".$_SESSION['profile']."' alt=''>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- end top -->
            </nav>
            <div class="content">
