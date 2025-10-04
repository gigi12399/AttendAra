<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminSemester";
    $_SESSION["activeTitle"] = "Semesters";
    include("res/admin/nav.php");

    // to display data in the edit page
    if(isset($_POST["editSemester"])){
        $editID = $_POST["editSemester"];
        $sql = "select * from semester where semesterID='$editID'";
        $result = mysqli_query($con, $sql);

        while($record = mysqli_fetch_array($result))
        {
            $id = $record["semesterID"];
            $semester = $record["semester"];
        }
    }
?>
        
    <!-- 
		- #SEMESTER FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2><?php echo isset($_POST["editSemester"]) ? "Semester Edition" : "Semester Insertion" ?></h2>
        </div>
        <form action="manage.php" method="post">
            <div class="view-form-body">
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> segment </span>
                    <input type="text" name="semester" id="semester" value="<?php echo isset($_POST["editSemester"]) ? $semester : '' ?>" required>
                    <label for="semester">Semester</label>
                </div>
                <div class="input-box">
                    <?php
                        if(isset($_POST["editSemester"]))
                        {
                            echo "
                                <input type='hidden' name='semesterID' value='$id'>
                                <button onclick='return semesterValidate()' type='submit' name='updateSemester' class='form_edit_btn'>
                                    <span class='material-symbols-sharp'> edit_square </span> UPDATE
                                </button>
                            ";
                        }else{
                            echo "
                                <button onclick='return semesterValidate()' type='submit' name='insertSemester' class='form_add_btn'>
                                    <span class='material-symbols-sharp'> library_add </span> INSERT
                                </button>
                            ";
                        }
                    ?>
                </div>
            </div>
        </form>
    </section>

<?php
    include('res/admin/footer.php')
?>