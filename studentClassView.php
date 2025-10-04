<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "studentClass";
    $_SESSION["activeTitle"] = "Classes";
    include("res/student/nav.php");
?>

    <!-- 
		- #Enrolled Class Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value="">Select Type....</option>
                <option value="classID">ID</option>
                <option value="session">Session</option>
                <option value="duration">Duration</option>
                <option value="time">Time</option>
                <option value="days">Days</option>
                <option value="semesterID">Semester</option>
                <option value="startDate">Start Date</option>
                <option value="endDate">End Date</option>
                <option value="enrollDate">Enrolled Date</option>
                </select>
                <input type="text" class="searchText visible" name="searchText" id="searchText" placeholder="Enter to search..">
                
                <input type="date" class="searchText invisible" name="searchDate" id="searchDate">
                
                
                <select id="searchBySemester" name="searchBySemester" class="searchType searchBySemester invisible">
                    <option value="">Search by Semester...</option>
                    <?php
                    $sql = "select * from semester";
                    $result = mysqli_query($con, $sql);
                    while($record = mysqli_fetch_array($result))
                    {
                        echo "<option value=".$record["semesterID"].">".$record["semester"]."</option>";
                    }
                    ?>
                </select>

                <select id="searchBySubject" name="searchBySubject" class="searchType">
                <option value="">Search by Subject...</option>
                <?php
                $sql = "select DISTINCT subject.* from subject
                        inner join class on subject.subjectID = class.subjectID
                        inner join enrollment on class.classID = enrollment.classID
                        inner join student on student.studentID = enrollment.studentID
                        where student.studentID = '" . $_SESSION['activeID'] . "'";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value=".$record["subjectID"].">".$record["subjectCode"]."</option>";
                }
                ?>
                </select>
                
                <select id="searchByTeacher" name="searchByTeacher" class="searchType">
                <option value="">Search by Teacher...</option>
                <?php
                $sql = "select DISTINCT teacher.* from teacher
                        inner join class on teacher.teacherID = class.teacherID
                        inner join enrollment on class.classID = enrollment.classID
                        inner join student on student.studentID = enrollment.studentID
                        where student.studentID = '" . $_SESSION['activeID'] . "'";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value=".$record["teacherID"].">".$record["username"]."</option>";
                }
                ?>
                </select>
                <div class="grid-search-btn">
                    <button onclick="return searchValidation4();" type="submit" class="search-btn" name="searchClass">
                        <span class='material-symbols-sharp'> search </span>
                    </button>
                    <button type="submit" class="refresh-btn" name="refreshClass">
                        <span class='material-symbols-sharp'> refresh </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
        
    <!-- 
		- #ENROLLED CLASS TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Enrolled Classes</h2>
            </div>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table" style="overflow-x: auto;">
                    <thead>
                        <tr>
                            <th>Class ID</th>
                            <th>Subject</th>
                            <th>Session</th>
                            <th>Teacher</th>
                            <th>Duration</th>
                            <th>Time</th>
                            <th>Days</th>
                            <th>Semester</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Enrolled Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchClass"]))
                            {

                                $whereClauses = [];
                                $whereClauses[] = "student.studentID = '" . $_SESSION['activeID'] . "'";

                                if (!empty($_POST["searchType"]) && !empty($_POST["searchText"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $text = mysqli_real_escape_string($con, $_POST["searchText"]);
                                    $whereClauses[] = "class.$type LIKE '%$text%'";
                                }

                                if (!empty($_POST["searchType"]) && !empty($_POST["searchDate"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $searchDate = mysqli_real_escape_string($con, $_POST["searchDate"]);
                                    if($type == "enrollDate"){
                                        $whereClauses[] = "enrollment.$type= '$searchDate'";
                                    }else{
                                        $whereClauses[] = "class.$type= '$searchDate'";
                                    }
                                }

                                
                                if (!empty($_POST["searchType"]) && !empty($_POST["searchBySemester"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $searchBySemester = mysqli_real_escape_string($con, $_POST["searchBySemester"]);
                                    $whereClauses[] = "semester.$type= '$searchBySemester'";
                                }


                                if (!empty($_POST["searchBySubject"])) {
                                    $subject = mysqli_real_escape_string($con, $_POST["searchBySubject"]);
                                    $whereClauses[] = "class.subjectID = '$subject'";
                                }

                                if (!empty($_POST["searchByTeacher"])) {
                                    $teacher = mysqli_real_escape_string($con, $_POST["searchByTeacher"]);
                                    $whereClauses[] = "class.teacherID = '$teacher'";
                                }


                                $whereSQL = "";
                                if (count($whereClauses) > 0) {
                                    $whereSQL = "WHERE " . implode(" AND ", $whereClauses);
                                }

                                $sql = "
                                        select class.classID as classID, subject.subjectCode as subjectCode, 
                                        class.session as session, teacher.username as teacher, class.duration as duration, class.time as time, class.days as days,
                                        semester.semester as semester, class.startDate as startDate, class.endDate as endDate, enrollment.enrollDate as enrollDate
                                        from class 
                                        inner join subject on subject.subjectID = class.subjectID
                                        inner join teacher on class.teacherID = teacher.teacherID
                                        inner join enrollment on class.classID = enrollment.classID
                                        inner join student on student.studentID = enrollment.studentID
                                        inner join semester on class.semesterID = semester.semesterID
                                        $whereSQL";

                            }else{
                                $sql = "select class.classID as classID, subject.subjectCode as subjectCode, 
                                        class.session as session, teacher.username as teacher, class.duration as duration, class.time as time, class.days as days,
                                        semester.semester as semester, class.startDate as startDate, class.endDate as endDate, enrollment.enrollDate as enrollDate
                                        from class 
                                        inner join subject on subject.subjectID = class.subjectID
                                        inner join teacher on class.teacherID = teacher.teacherID
                                        inner join enrollment on class.classID = enrollment.classID
                                        inner join student on student.studentID = enrollment.studentID
                                        inner join semester on class.semesterID = semester.semesterID
                                        where student.studentID = '" . $_SESSION['activeID'] . "'";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $classID = $record["classID"];
                                $subject = $record["subjectCode"];
                                $session = $record["session"];
                                $teacher = $record["teacher"];
                                $duration = $record["duration"];
                                $time = $record["time"];
                                $days = $record["days"];
                                $semester = $record["semester"];
                                $startDate = $record["startDate"];
                                $endDate = $record["endDate"];
                                $enrollDate = $record["enrollDate"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$classID</td>
                                        <td data-label='Subject'>$subject</td>
                                        <td data-label='Session'>$session</td>
                                        <td data-label='Teacher'>$teacher</td>
                                        <td data-label='Duration'>$duration</td>
                                        <td data-label='Time'>$time</td>
                                        <td data-label='Days'>$days</td>
                                        <td data-label='Semester'>$semester</td>
                                        <td data-label='Start Date'>$startDate</td>
                                        <td data-label='End Date'>$endDate</td>
                                        <td data-label='Enrolled Date'>$enrollDate</td>
                                    </tr>
                                ";
                            }
                        ?>
                            
                    </tbody>
                    
                </table>
            </form>
        </div>
    </section>

<?php
    include('res/student/footer.php')
?>