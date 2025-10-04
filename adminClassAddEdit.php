<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminClass";
    $_SESSION["activeTitle"] = "Classes";
    include("res/admin/nav.php");

    // to display data in the edit page
    if(isset($_POST["editClass"])){
        $editID = $_POST["editClass"];
        $sql = "select * 
                from class 
                inner join subject on class.subjectID = subject.subjectID
                inner join teacher on class.teacherID = teacher.teacherID
                inner join semester on class.semesterID = semester.semesterID
                where classID='$editID'";
        $result = mysqli_query($con, $sql);

        while($record = mysqli_fetch_array($result))
        {
            $classID = $record["classID"];
            $subjectID = $record["subjectID"];
            $session = $record["session"];
            $teacherID = $record["teacherID"];
            $duration = $record["duration"];
            $time = $record["time"];
            $days = $record["days"];
            $semesterID = $record["semesterID"];
            $startDate = $record["startDate"];
            $endDate = $record["endDate"];
        }
    }
?>
        
    <!-- 
		- #CLASS FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2><?php echo isset($_POST["editClass"]) ? "Class Edition" : "Class Insertion" ?></h2>
        </div>
        <div class="scroll-form">
            <form action="manage.php" method="post">
                <div class="view-form-body">
                    <div class="input-box">
                    <select name="subject" id="subject">
                        <option value="" selected>Choose Subject...</option>
                        <?php
                            $sql = "select * from subject";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                $selected = (isset($_POST["editClass"]) && $record["subjectID"] == $subjectID) ? " selected" : "";
                                echo "<option value='" . $record["subjectID"] . "' $selected>" . $record["subjectCode"] . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                        <span class="material-symbols-sharp icon"> cards </span>
                        <input type="text" name="session" id="session" value="<?php echo isset($_POST["editClass"]) ? $session : '' ?>" required>
                        <label for="session">Session</label>
                    </div>
                    <div class="input-box">
                    <select name="teacher" id="teacher">
                        <option value="" selected>Choose Teacher...</option>
                        <?php
                            $sql = "select * from teacher";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                $selected = (isset($_POST["editClass"]) && $record["teacherID"] == $teacherID) ? " selected" : "";
                                echo "<option value='" . $record["teacherID"] . "' $selected>" . $record["username"] . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                        <span class="material-symbols-sharp icon"> calendar_clock </span>
                        <input type="number" name="duration" id="duration" value="<?php echo isset($_POST["editClass"]) ? $duration : "" ?>" required>
                        <label for="duration">Duration(Days)</label>
                    </div>
                    <div class="input-box">
                        <span class="material-symbols-sharp icon"> nest_clock_farsight_analog </span>
                        <input type="text" name="time" id="time" value="<?php echo isset($_POST["editClass"]) ? $time : "" ?>" required>
                        <label for="time">Time</label>
                    </div>
                    <div class="input-box">
                        <span class="material-symbols-sharp icon"> calendar_today </span>
                        <input type="text" name="days" id="days" value="<?php echo isset($_POST["editClass"]) ? $days : "" ?>" required>
                        <label for="days">Days</label>
                    </div>
                    <div class="input-box">
                    <select name="semesterID" id="semesterID">
                        <option value="" selected>Choose Semester...</option>
                        <?php
                            $sql = "select * from semester";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                $selected = (isset($_POST["editClass"]) && $record["semesterID"] == $semesterID) ? " selected" : "";
                                echo "<option value='" . $record["semesterID"] . "' $selected>" . $record["semester"] . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                        <input type="date" name="startDate" id="startDate" value="<?php echo isset($_POST["editClass"]) ? $startDate : "" ?>">
                        <label class="dateLabel" for="startDate">Stard Date</label>
                    </div>
                    <div class="input-box">
                        <input type="date" name="endDate" id="endDate" value="<?php echo isset($_POST["editClass"]) ? $endDate : "" ?>">
                        <label class="dateLabel" for="endDate">End Date</label>
                    </div>
                    <div class="input-box">
                        <?php
                            if(isset($_POST["editClass"]))
                            {
                                echo "
                                    <input type='hidden' name='classID' value='$classID'>
                                    <button onclick='return classValidate()' type='submit' name='updateClass' class='form_edit_btn'>
                                        <span class='material-symbols-sharp'> edit_square </span> UPDATE
                                    </button>
                                ";
                            }else{
                                echo "
                                    <button onclick='return classValidate()' type='submit' name='insertClass' class='form_add_btn'>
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