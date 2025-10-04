<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminSubject";
    $_SESSION["activeTitle"] = "Subjects";
    include("res/admin/nav.php");

    // to display data in the edit page
    if(isset($_POST["editSubject"])){
        $editID = $_POST["editSubject"];
        $sql = "select * from subject where subjectID='$editID'";
        $result = mysqli_query($con, $sql);

        while($record = mysqli_fetch_array($result))
        {
            $id = $record["subjectID"];
            $subjectCode = $record["subjectCode"];
            $subjectName = $record["subjectName"];
        }
    }
?>
        
    <!-- 
		- #SUBJECT FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2><?php echo isset($_POST["editSubject"]) ? "Subject Edition" : "Subject Insertion" ?></h2>
        </div>
        <form action="manage.php" method="post">
            <div class="view-form-body">
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> topic </span>
                    <input type="text" name="subjectCode" id="subjectCode" value="<?php echo isset($_POST["editSubject"]) ? $subjectCode : '' ?>" required>
                    <label for="subjectCode">Code</label>
                </div>
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> book_2 </span>
                    <input type="text" name="subjectName" id="subjectName" value="<?php echo isset($_POST["editSubject"]) ? $subjectName : '' ?>" required>
                    <label for="subjectName">Subject</label>
                </div>
                <div class="input-box">
                    <?php
                        if(isset($_POST["editSubject"]))
                        {
                            echo "
                                <input type='hidden' name='subjectID' value='$id'>
                                <button onclick='return subjectValidate()' type='submit' name='updateSubject' class='form_edit_btn'>
                                    <span class='material-symbols-sharp'> edit_square </span> UPDATE
                                </button>
                            ";
                        }else{
                            echo "
                                <button onclick='return subjectValidate()' type='submit' name='insertSubject' class='form_add_btn'>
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