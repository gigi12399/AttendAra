<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "studentAttendance";
    $_SESSION["activeTitle"] = "Attendance";
    include("res/student/nav.php");
    $studentID = $_SESSION['activeID'];
?>
    <!-- 
        - #Semester and Subject Search View
    -->


        <div class="semesterSubjectContainer">
            <div class="semesterContainer">
                <select id="semester" name="semesterID" class="semester" data-studentid="<?php echo $studentID ?>">
                    <option value="">Select Semester....</option>
                    <?php
                        $sql = "select * from semester order by semesterID";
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
	
    <script src="res/student/attendance.js"></script>
<?php
    include('res/student/footer.php');
?>