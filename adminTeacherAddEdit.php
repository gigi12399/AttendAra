<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminTeacher";
    $_SESSION["activeTitle"] = "Teachers";
    include("res/admin/nav.php");

    // to display data in the edit page
    if(isset($_POST["editTeacher"])){
        $editID = $_POST["editTeacher"];
        $sql = "select * from teacher where teacherID='$editID'";
        $result = mysqli_query($con, $sql);

        while($record = mysqli_fetch_array($result))
        {
            $id = $record["teacherID"];
            $username = $record["username"];
            $profile = $record["profile"];
            $email = $record["email"];
            $phone = $record["phone"];
            $address = $record["address"];
        }
    }
?>
        
    <!-- 
		- #TEACHER FORM
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2><?php echo isset($_POST["editTeacher"]) ? "Teacher Edition" : "Teacher Insertion" ?></h2>
        </div>
        <form action="manage.php" method="post" enctype="multipart/form-data">
            <div class="view-form-body">
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> person </span>
                    <input type="text" name="username" id="username" value="<?php echo isset($_POST["editTeacher"]) ? $username : '' ?>" required>
                    <label for="username">Username</label>
                </div>
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> email </span>
                    <input type="email" name="email" id="email" value="<?php echo isset($_POST["editTeacher"]) ? $email : '' ?>" required>
                    <label for="email">Email</label>
                </div>
                <?php
                    if(!isset($_POST["editTeacher"]))
                    {
                        echo "
                            <div class='input-box'>
                            <span class='material-symbols-sharp icon' id='eyeicon'> visibility </span>
                            <input type='password' name='password' id='password' required>
                            <label for='password'>Password</label>
                            <span id='pwd-length'></span>
                        </div>
                        <div class='input-box'>
                            <span class='material-symbols-sharp icon' id='confirm-eyeicon'> visibility </span>
                            <input type='password' name='password' id='confirm-password' required>
                            <label for='password'>Confirm Password</label>
                            <span id='pwd-error'></span>
                        </div>
                        ";
                    }
                ?>
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> phone_iphone </span>
                    <input type="text" name="phone" id="phone" value="<?php echo isset($_POST["editTeacher"]) ? $phone : '' ?>" required>
                    <label for="phone">Phone</label>
                </div>
                <div class="input-box">
                    <span class="material-symbols-sharp icon"> add_home </span>
                    <input type="text" name="address" id="address" value="<?php echo isset($_POST["editTeacher"]) ? $address : '' ?>" required>
                    <label for="address">Address</label>
                </div>
                <div class="input-box" style="display: flex;">
                    <input type="file" name="profile" id="profile" style="border: none;">
                    <?php
                        if(isset($_POST["editTeacher"]))
                        {
                            echo "
                                <img src='res/images/teacher/$id/$profile' class='tableProfile'>
                            ";
                        }
                    ?>
                </div>
                <div class="input-box">
                    <?php
                        if(isset($_POST["editTeacher"]))
                        {
                            echo "
                                <input type='hidden' name='teacherID' value='$id'>
                                <button onclick='return editValidate()' type='submit' name='updateTeacher' class='form_edit_btn'>
                                    <span class='material-symbols-sharp'> person_edit </span> UPDATE
                                </button>
                            ";
                        }else{
                            echo "
                                <button onclick='return insertValidate()' type='submit' name='insertTeacher' class='form_add_btn'>
                                    <span class='material-symbols-sharp'> person_add </span> INSERT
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