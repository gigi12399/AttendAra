<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "studentDashboard";
    $_SESSION["activeTitle"] = "Dashboard";
    $studentID = $_SESSION['activeID'];
    include("res/student/nav.php");
?>
        
                <!-- main section start -->
                <main>
                    <div class="insights">
                        <!-- start classes -->
                        <div class="classes">
                            <span class="material-symbols-sharp">event</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>My Enrolled Classes</h3>
                                    <?php
                                    
                                    $sql = "select count(*) as myEnrolledClasses from enrollment where studentID = $studentID";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["myEnrolledClasses"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>All Years</small>
                        </div>
                        <!-- end classes -->

                        <!-- start present -->
                        <div class="present">
                            <span class="material-symbols-sharp">event_available</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>Present Days</h3>
                                    <?php
                                    
                                    $sql = "select count(*) as totalPresent from attendance where studentID = $studentID and status = 'present'";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["totalPresent"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>For All Years</small>
                        </div>
                        <!-- end present -->

                        <!-- start absences -->
                        <div class="absences">
                            <span class="material-symbols-sharp">event_busy</span>
                            <div class="middle">
                                <div class="left">
                                    <h3>Absences</h3>
                                    <?php
                                    
                                    $sql = "select count(*) as totalAbsence from attendance where studentID = $studentID and status = 'absence'";
                                    $result = mysqli_query($con, $sql);
                                    $record = $result->fetch_all(MYSQLI_ASSOC);
                                    ?>
                                    <h1><?php echo $record[0]["totalAbsence"]; ?></h1>
                                </div>
                                <div class="progress">
                                    <svg>
                                        <circle r="30" cy="40" cx="40"></circle>
                                    </svg>
                                    <div class="number">100%</div>
                                </div>
                            </div>
                            <small>For All Years</small>
                        </div>
                        <!-- end absences -->
                    </div>
                    <!-- end insides -->


                    <!-- start Attendance History -->
                    <div class="recent_order">
                        <h1>Latest Attendance History</h1>
                        <table>
                            <thead>
                                <tr>
                                    <th>Class ID</th>
                                    <th>Subject Code</th>
                                    <th>Session</th>
                                    <th>Semester</th>
                                    <th>Attendance Created Date</th>
                                    <th>Scanned Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                
                                    $sql = "select class.classID, subject.subjectCode, class.session, semester.semester, class_attendance_token.createdDate, attendance.registered_at, attendance.status from class
                                        inner join class_attendance_token on class.classID = class_attendance_token.classID
                                        inner join attendance on class_attendance_token.classDateID = attendance.classDateID
                                        inner join subject on class.subjectID = subject.subjectID
                                        inner join semester on class.semesterID = semester.semesterID
                                        where studentID = 2 order by attendance.attendanceID desc limit 3
                                    ";
                                    $result = mysqli_query($con, $sql);
                                    while($record = mysqli_fetch_array($result)){
                                        $classID = $record["classID"];
                                        $subjectCode = $record["subjectCode"];
                                        $session = $record["session"];
                                        $semester = $record["semester"];
                                        $createdDate = $record["createdDate"];
                                        $registered_at = $record["registered_at"];
                                        $status = $record["status"];

                                        echo "<tr>
                                                <td>$classID</td>
                                                <td>$subjectCode</td>
                                                <td>$session</td>
                                                <td>$semester</td>
                                                <td>$createdDate</td>
                                                <td>$registered_at</td>";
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
                                    <td colspan="7"><a class="showAll" href="studentAttendance.php">Show All</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- end Attendance History -->

                </main>
                <!-- main section end -->


                <!-- right section start -->
                <div class="right">
                    
                    <!-- Start Motivation Box -->
                    <div class="recent_updates">
                        <h2>Student Zone</h2>
                        <div class="updates">

                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/attendance.png" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Attendance</b> is the first step to success.”</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/study.jpg" alt="">
                                </div>
                                <div class="message">
                                    <p><b>Study Tip:</b> Review your notes within 24 hours for better memory.</p>
                                </div>
                            </div>
                            <div class="update">
                                <div class="profile-photo">
                                    <img src="res/images/general/smallSteps.jpg" alt="">
                                </div>
                                <div class="message">
                                    <p>“<b>Small steps</b> every day lead to big results.”</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Motivation Box -->

                    
                    <!-- Start Quick Reminders -->
                    <div class="quick_reminders">
                        <h2>Quick Reminders</h2>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">qr_code_scanner</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>Don’t Forget</h3>
                                    <small class="text-muted">Scan the QR code before the class ends!</small>
                                </div>
                            </div>
                        </div>

                        <div class="item onlion">
                            <div class="icon">
                                <span class="material-symbols-sharp">emoji_objects</span>
                            </div>
                            <div class="right_text">
                                <div class="info">
                                    <h3>Did You Know?</h3>
                                    <small class="text-muted">80% attendance is required to pass!</small>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end Quick Reminders -->
                </div>

<?php
    include('res/student/footer.php')
?>