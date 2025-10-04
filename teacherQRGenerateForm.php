<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "teacherQRGenerate";
    $_SESSION["activeTitle"] = "QR";
    include("res/teacher/nav.php");
?>
        
    <!-- 
		- #QR GENERATE FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 3rem;">
            <h2>QR Generate Form</h2>
        </div>
        <div class="scroll-form">
            <form action="teacherQRGenerate.php" method="post">
                <div class="view-form-body">
                    <div class="input-box">
                    <select name="class" id="class">
                        <option value="" selected>Choose Class...</option>
                        <?php
                            $sql = "select * 
                                        from class 
                                        inner join subject on class.subjectID = subject.subjectID
                                        inner join teacher on class.teacherID = teacher.teacherID
                                        where class.teacherID = '" . $_SESSION['activeID'] . "'";
                            $result = mysqli_query($con, $sql);
                            while($record = mysqli_fetch_array($result))
                            {
                                echo "<option value='" . $record["classID"] . "' $selected>" . $record["subjectCode"] . "(" . $record["session"] . ")" . "</option>";
                            }
                        ?>
                    </select>
                    </div>
                    <div class="input-box">
                        <button onclick='return classValidate()' type='submit' name='generateQR' class='form_add_btn'>
                            <span class='material-symbols-sharp'> qr_code_2 </span> GENERATE
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

<?php
    include('res/teacher/footer.php')
?>