<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "teacherDashboard";
    $_SESSION["activeTitle"] = "Dashboard";
    $teacherID = $_SESSION['activeID'];
    include("res/teacher/nav.php");
?>
        
                <!-- main section start -->
                <main>
                    <div class="insights">
                        <!-- start class -->
                        <div class="class">
                            <span class="material-symbols-sharp">groups</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>MY Classes</h3>
                                    <?php
                                    
                                    $sql = "select count(*) as myTotalClasses from class where teacherID = $teacherID  and NOW() < endDate";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["myTotalClasses"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>Ongoing This Semester</small>
                        </div>
                        <!-- end class -->

                        <!-- start qr_code -->
                        <div class="qr_code">
                            <span class="material-symbols-sharp">qr_code</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>QR Codes Generated</h3>
                                    <?php
                                    
                                    $sql = "select count(*) as totalGeneratedQRCode from class_attendance_token 
                                    where classID in (select classID from class where teacherID = $teacherID and NOW() < class.endDate)";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["totalGeneratedQRCode"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">80%</div>
                                </div>
                            </div>
                            <small>For Active Classes</small>
                        </div>
                        <!-- end qr_code -->

                        <!-- start students -->
                        <div class="students">
                            <span class="material-symbols-sharp">face_4</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>My Students</h3>
                                    <?php
                                    
                                    $sql = "select count(DISTINCT student.studentID) as myStudents from enrollment
                                    inner join class on enrollment.classID = class.classID
                                    inner join student on enrollment.studentID = student.studentID
                                    where class.teacherID = 1";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["myStudents"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>All Departments</small>
                        </div>
                        <!-- end students -->
                    </div>
                    <!-- end insides -->


                    <!-- start Class Attendance -->
                    <div class="recent_order">
                        <h1>The latest Class Attendance</h1>
                        <table>
                            <thead>
                                <tr>
                                    <th>Class ID</th>
                                    <th>Student</th>
                                    <th>Subject Code</th>
                                    <th>Session</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                
                                    $sql = "select class.classID, subject.subjectCode, class.session, semester.semester, student.username, attendance.status from attendance
                                        inner join student on attendance.studentID = student.studentID
                                        inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
                                        inner join class on class_attendance_token.classID = class.classID
                                        inner join subject on class.subjectID = subject.subjectID
                                        inner join semester on class.semesterID = semester.semesterID
                                        where attendance.classDateID = (select class_attendance_token.classDateID from class_attendance_token
                                        where class_attendance_token.classID in (select class.classID from class where class.teacherID = 1) order by classDateID desc limit 1);
                                    ";
                                    $result = mysqli_query($con, $sql);
                                    while($record = mysqli_fetch_array($result)){
                                        $classID = $record["classID"];
                                        $student = $record["username"];
                                        $subjectCode = $record["subjectCode"];
                                        $session = $record["session"];
                                        $semester = $record["semester"];
                                        $status = $record["status"];

                                        echo "<tr>
                                                <td>$classID</td>
                                                <td>$student</td>
                                                <td>$subjectCode</td>
                                                <td>$session</td>
                                                <td>$semester</td>";
                                        if($status == "present")
                                        {
                                            echo "<td class='primary'>$status</td>";
                                        }else{
                                            echo "<td class='danger'>$status</td>";
                                        }
                                        echo "</tr>";
                                    }
                                
                                ?>
                                <tr>
                                    <td colspan="6"><a class="showAll" href="teacherAttendance.php">Show All</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- end Class Attendance -->

                </main>
                <!-- main section end -->


                <!-- right section start -->
                <div class="right">
                    
                    <!-- Start Teacher Notes -->
                    <div class="recent_updates">
                        <h2>Teacher Notes</h2>
                        <div class="updates">

                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/lesson.jpg" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Every lesson</b> plants a seed for tomorrow.”</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/hundredLives.jpg" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Teach once,</b> touch a hundred lives.”</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/profession.png" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Teaching</b> is the one profession that creates all others.”</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Start Teacher Notes -->

                    
                    <!-- Start Quick Tips -->
                    <div class="quick_tips">
                        <h2>Quick Tips</h2>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">fact_check</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>Check QR Code</h3>
                                    <small class="text-muted">Always scan your own code before class starts.</small>
                                </div>
                            </div>
                        </div>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">support_agent</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>Need Support?</h3>
                                    <small class="text-muted">Contact admin if your QR isn’t working.</small>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- End Quick Tips -->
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
    include('res/teacher/footer.php')
?>