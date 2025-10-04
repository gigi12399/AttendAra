<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminEnrollment";
    $_SESSION["activeTitle"] = "Enrollments";
    include("res/admin/nav.php");

    // to show data in the edit page
    if(isset($_POST["editEnrollment"])){
        $editID = $_POST["editEnrollment"];
        $sql = "select * 
                from enrollment 
                inner join class on enrollment.classID = class.classID
                inner join student on enrollment.studentID = student.studentID
                where enrollmentID='$editID'";
        $result = mysqli_query($con, $sql);

        while($record = mysqli_fetch_array($result))
        {
            $enrollmentID = $record["enrollmentID"];
            $classID = $record["classID"];
            $studentID = $record["studentID"];
            $enrollDate = $record["enrollDate"];
        }
    }
?>
        
    <!-- 
		- #ENROLLMENT FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2><?php echo isset($_POST["editEnrollment"]) ? "Enrollment Edition" : "Enrollment Insertion" ?></h2>
        </div>
        <div class="scroll-form">
            <form action="manage.php" method="post">
                <div class="view-form-body">
                    <div class="input-box">
                    <select name="class" id="class">
                        <option value="" selected>Choose Class...</option>
                        <?php
                            $sql = "select * from class
                            inner join subject on class.subjectID = subject.subjectID";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                $selected = (isset($_POST["editEnrollment"]) && $record["classID"] == $classID) ? " selected" : "";
                                echo "<option value='" . $record["classID"] . "' $selected>" . $record["subjectCode"] . "(" . $record["session"] . ")" . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                    <select name="student" id="student">
                        <option value="" selected>Choose Student...</option>
                        <?php
                            $sql = "select * from student";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                $selected = (isset($_POST["editEnrollment"]) && $record["studentID"] == $studentID) ? " selected" : "";
                                echo "<option value='" . $record["studentID"] . "' $selected>" . $record["username"] . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                        <input type="date" name="enrollDate" id="enrollDate" value="<?php echo isset($_POST["editEnrollment"]) ? $enrollDate : "" ?>">
                        <label class="dateLabel" for="enrollDate">Enrolled Date</label>
                    </div>
                    <div class="input-box">
                        <?php
                            if(isset($_POST["editEnrollment"]))
                            {
                                echo "
                                    <input type='hidden' name='enrollmentID' value='$enrollmentID'>
                                    <button onclick='return enrollmentValidate()' type='submit' name='updateEnrollment' class='form_edit_btn'>
                                        <span class='material-symbols-sharp'> edit_square </span> UPDATE
                                    </button>
                                ";
                            }else{
                                echo "
                                    <button onclick='return enrollmentValidate()' type='submit' name='insertEnrollment' class='form_add_btn'>
                                        <span class='material-symbols-sharp'> library_add </span> INSERT
                                    </button>
                                ";
                            }
                        ?>
                    </div>
                </div>
            </form>
        </div>
    </section>

<?php
    include('res/admin/footer.php')
?>