<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>AttendAra - Student Site</title>
    <link rel="stylesheet" href="res/student/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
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
                <a href="studentDashboard.php" id="dashboard" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentDashboard" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">grid_view</span>
                    <h3>Dashboard</h3>
                </a>

                <a href="studentClassView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentClass" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">book_3</span>
                    <h3>Enrolled Classes</h3>
                </a>

                <a href="studentQRScan.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentQRScan" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">qr_code_2</span>
                    <h3>Scan QR</h3>
                </a>

                <a href="studentAdminView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentAdmin" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">person_outline</span>
                    <h3>Administrators</h3>
                </a>
                
                <a href="studentTeacherView.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentTeacher" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">person_book</span>
                    <h3>Teachers</h3>
                </a>
                
                <a href="studentAttendance.php" class="<?php echo (isset($_SESSION["activePage"])) && $_SESSION["activePage"] == "studentAttendance" ? "active" : "" ?>">
                    <span class="material-symbols-sharp">assignment</span>
                    <h3>Attendances</h3>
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
                                    echo "<img src='res/images/student/".$_SESSION['activeID']."/".$_SESSION['profile']."' alt=''>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- end top -->
            </nav>
            <div class="content">
