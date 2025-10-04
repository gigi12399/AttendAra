<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminDashboard";
    $_SESSION["activeTitle"] = "Dashboard";
    include("res/admin/nav.php");
?>
        
                <!-- main section start -->
                <main>
                    <div class="insights">
                        <!-- start Student -->
                        <div class="student">
                            <span class="material-symbols-sharp">face_4</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>Total Student</h3>
                                    <?php 
                                    
                                    $sql = "select count(*) as totalStudent from student";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["totalStudent"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>All Department</small>
                        </div>
                        <!-- end Student -->

                        <!-- start teacher -->
                        <div class="teacher">
                            <span class="material-symbols-sharp">school</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>Total Teacher</h3>
                                    <?php 
                                        $sql = "select count(*) as totalTeacher from teacher";
                                        $result = mysqli_query($con, $sql);
                                        $record = $result->fetch_all(MYSQLI_ASSOC);
                                        ?>
                                        <h1><?php echo $record[0]["totalTeacher"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>Active Faculty</small>
                        </div>
                        <!-- end teacher -->

                        <!-- start class -->
                        <div class="class">
                            <span class="material-symbols-sharp">event</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>Active Classes</h3>
                                    <?php 
                                        $sql = "select count(*) as activeClasses from class where NOW() < endDate";
                                        $result = mysqli_query($con, $sql);
                                        $record = $result->fetch_all(MYSQLI_ASSOC);
                                        ?>
                                        <h1><?php echo $record[0]["activeClasses"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">85%</div>
                                </div>
                            </div>
                            <small>Current Year</small>
                        </div>
                        <!-- end class -->
                    </div>


                    <!-- start Current Subjects -->
                    <div class="recent_order">
                        <h1>Current Subjects</h1>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject ID</th>
                                    <th>Subject Code</th>
                                    <th>Subject Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 

                                    $sql = "select * from subject limit 3";
                                    $result = mysqli_query($con, $sql);
                                    while($record = mysqli_fetch_array($result)){
                                        $subjectID = $record["subjectID"];
                                        $subjectCode = $record["subjectCode"];
                                        $subjectName = $record["subjectName"];

                                        echo "
                                            <tr>
                                                <td>$subjectID</td>
                                                <td>$subjectCode</td>
                                                <td>$subjectName</td>
                                            </tr>
                                        ";
                                    }

                                ?>
                                <tr>
                                    <td colspan="3"><a class="showAll" href="adminSubjectView.php">Show All</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- end Current Subjects -->

                </main>
                <!-- main section end -->


                <!-- right section start -->
                <div class="right">
                    
                    <!-- Start recent update -->
                    <div class="recent_updates">
                        <h2>Admin Wisdom</h2>
                        <div class="updates">

                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/outcome.png" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Great systems</b> build great outcomes.”</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/qr.png" alt="">
                                </div>
                                <div class="message">
                                    <p><b>Did you know?</b> QR stands for “Quick Response.”</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/learningEnvironment.jpg" alt="">
                                </div>
                                <div class="message">
                                    <p><b>Your decisions</b> shape the learning environment.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- end recent update -->

                    
                    <!-- Start Insights -->
                    <div class="sales_analytics">
                        <h2>Admin Insights</h2>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">school</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>Knowledge Byte</h3>
                                    <small class="text-muted">“Attendance is the foundation of academic success.”</small>
                                </div>
                            </div>
                        </div>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">lightbulb</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>System Tip</h3>
                                    <small class="text-muted">Keep class data updated weekly.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Insights -->
                </div>

<?php
    if($_SESSION['checkAttendance'] != "true"){
?>
    <script>
        
        fetch('attendanceReminder.php')
            .then(response => response.json())
            .then(data => {
                if(data.status === "error"){
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error('Error running attendance check:', error));
            
    </script>
<?php         
    }
    include('res/admin/footer.php')
?>