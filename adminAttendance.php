<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminAttendance";
    $_SESSION["activeTitle"] = "Attendance";
    include("res/admin/nav.php");
?>
    <!-- 
        - #Semester and Subject Search View
    -->

    <form id="myForm">
        <div class="semesterSubjectContainer">
            <div class="semesterContainer">
                <select id="semester" name="semesterID" class="semester">
                    <option value="">Select Semester....</option>
                    <?php
                        $sql = "select * from semester order by semesterID desc";
                        $result = mysqli_query($con, $sql);
                        while($record = mysqli_fetch_array($result)){
                            $semesterID = $record["semesterID"];
                            $semester = $record["semester"];
                            echo "
                                <option value='$semesterID'>$semester</option>
                            ";
                        }
                    ?>
                </select>
                <span class="material-symbols-sharp icon"> school </span>
            </div>
            <div class="subjectContainer">
                <select id="subject" name="subjectID" class="subject">
                    <option value="">Select Subject....</option>
                    <?php
                        $sql = "select * from subject";
                        $result = mysqli_query($con, $sql);
                        while($record = mysqli_fetch_array($result)){
                            $subjectID = $record["subjectID"];
                            $subjectCode = $record["subjectCode"];
                            echo "
                                <option value='$subjectID'>$subjectCode</option>
                            ";
                        }
                    ?>
                </select>
                <span class="material-symbols-sharp icon"> book </span>
            </div>

            <div class="buttonContainer">
                <button type="submit" class="search-btn"><span class="material-symbols-sharp icon"> web_traffic </span></button>
            </div>
        </div>
    </form>
        
    <!-- 
		- #Session Select View
	-->
    <div id="getSession">
        
    </div>

    <!-- 
		- #Attendance Table View
	-->
    <div id="attendance_table_header" style="overflow-x: auto;">

    </div>
	
    <script src="res/admin/attendance.js"></script>
<?php
    include('res/admin/footer.php');
?>