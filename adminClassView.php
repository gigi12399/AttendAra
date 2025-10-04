<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminClass";
    $_SESSION["activeTitle"] = "Classes";
    include("res/admin/nav.php");
?>

    <!-- 
		- #Class Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value="">Select Type....</option>
                <option value="classID">ID</option>
                <option value="session">Session</option>
                <option value="time">Time</option>
                <option value="days">Days</option>
                <option value="semesterID">Semester</option>
                <option value="startDate">startDate</option>
                <option value="endDate">endDate</option>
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
                $sql = "select * from subject";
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
                $sql = "select * from teacher";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value=".$record["teacherID"].">".$record["username"]."</option>";
                }
                ?>
                </select>
                <div class="grid-search-btn">
                    <button onclick="return searchValidation3();" type="submit" class="search-btn" name="searchClass">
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
		- #CLASS TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Classes</h2>
            </div>
            <a href="adminClassAddEdit.php" class="add-btn" title="Create New Class">
                <span class="material-symbols-sharp"> library_add </span>
            </a>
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
                            <th>Duration(Days)</th>
                            <th>Time</th>
                            <th>Days</th>
                            <th>Semester</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchClass"]))
                            {

                                $whereClauses = [];

                                if (!empty($_POST["searchType"]) && !empty($_POST["searchText"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $text = mysqli_real_escape_string($con, $_POST["searchText"]);
                                    $whereClauses[] = "$type LIKE '%$text%'";
                                }

                                if (!empty($_POST["searchType"]) && !empty($_POST["searchDate"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $searchDate = mysqli_real_escape_string($con, $_POST["searchDate"]);
                                    $whereClauses[] = "$type= '$searchDate'";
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
                                select *
                                from class 
                                inner join subject on class.subjectID = subject.subjectID
                                inner join teacher on class.teacherID = teacher.teacherID
                                inner join semester on class.semesterID = semester.semesterID
                                $whereSQL
                                ";

                            }else{
                                $sql = "select *
                                        from class 
                                        inner join subject on class.subjectID = subject.subjectID
                                        inner join teacher on class.teacherID = teacher.teacherID
                                        inner join semester on class.semesterID = semester.semesterID";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $classID = $record["classID"];
                                $subject = $record["subjectCode"];
                                $session = $record["session"];
                                $teacher = $record["username"];
                                $duration = $record["duration"];
                                $time = $record["time"];
                                $days = $record["days"];
                                $semester = $record["semester"];
                                $startDate = $record["startDate"];
                                $endDate = $record["endDate"];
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
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editClass' title='Edit' value=$classID>
                                                    <span class='material-symbols-sharp'> edit_square </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteClass' onclick='return confirm(\"Are you sure to delete Class?\");' title='Delete' value=$classID>
                                                    <span class='material-symbols-sharp'> delete </span>
                                                </button>
                                            </div>
                                        </td>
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
    include('res/admin/footer.php')
?>