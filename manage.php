<?php 
include("DBconnect.php");

/************************************************************************************************\
                                        #ADMIN
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertAdmin"]))
{
    //access data
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    $file_name = $_FILES["profile"]["name"];//get image name
    $temp = $_FILES["profile"]["tmp_name"];//store image in temporary space


    // check whether email is unique
    $sql = "select count(*) as unique_email from admin where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0){
            echo "
                <script>
                    alert('Your email is already used in the other account. Try with the different one.');
                    window.location.href = 'adminAdminAddEdit.php';
                </script>
            ";
            return;
        }
    }

    // encrypt the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    //save in the database
    $sql = "insert into admin(username, email, password, profile, phone, address) values('$username', '$email', '$password_hash', '$file_name', '$phone', '$address')";

    if(mysqli_query($con, $sql))
    {
        // select the lasted id to create new folder
        $sql = "select MAX(adminID) as last_id from admin";
        $result = mysqli_query($con, $sql);
        $id = "";

        while($record = mysqli_fetch_array($result)){
            $id = $record["last_id"];
        }

        $folder_path = "res/images/admin/".$id;
        $folder = $folder_path."/".$file_name;//project directory for image where want to paste
        if(!file_exists($folder_path))
        {
            mkdir($folder_path, 0777, true);
        }
        if($file_name == "")
        {
            echo "
                <script>
                    alert('Admin Insertion is successful.');
                    window.location.href = 'adminAdminView.php';
                </script>
            ";
        }else{
            if(move_uploaded_file($temp, $folder))
            {
                echo "
                    <script>
                        alert('Admin Insertion is successful.');
                        window.location.href = 'adminAdminView.php';
                    </script>
                ";
            }else{
                echo "
                    <script>
                        alert('Image cannot upload.');
                        window.location.href = 'adminAdminView.php';
                    </script>
                ";
            }
        }
        
    }else{
        echo "
                <script>
                    alert('Admin insertion is unsuccessful!!');
                    window.location.href = 'adminAdminAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editAdmin"]))
{
    $editID = $_POST["editAdmin"];
    echo "
        <form id='editForm' action='adminAdminAddEdit.php' method='POST'>
            <input type='hidden' name='editAdmin' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the admin data into the database------*/
if(isset($_POST["updateAdmin"])){
    $adminID = $_POST["adminID"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    // check whether email is unique
    $sql = "select count(*) as unique_email, adminID from admin where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0 && $record["adminID"] != $adminID){
            echo "
                <form id='editForm' action='adminAdminAddEdit.php' method='POST'>
                    <input type='hidden' name='editAdmin' value='$adminID'>
                </form>

                <script>
                    alert('Your email is already used in the other account. Try with the different one.');
                    document.getElementById('editForm').submit();
                </script>
            ";
            return;
        }
    }

    //check whether photo is reuploaded

    if(isset($_FILES["profile"]) && $_FILES["profile"]['error'] == 0)
    {
        $filename = $_FILES["profile"]['name']; //get image name
        $temp = $_FILES["profile"]['tmp_name']; //store image in temporary space

        $folder = "res/images/admin/".$adminID."/".$filename; //directory for image where  want to paste

        $oldFilename = "";

        // select old profile name
        $sql = "select profile from admin where adminID='$adminID'";
        $result = mysqli_query($con, $sql);
        while($record = mysqli_fetch_array($result))
        {
            $oldFilename = $record["profile"];
        }

        // connect database and provide update query with new photo
        $sql = "update admin set username='$username', email='$email', profile='$filename', phone='$phone', address='$address' where adminID=$adminID";
        if(mysqli_query($con, $sql))
		{
            if(move_uploaded_file($temp, $folder))
            {
                if($oldFilename != "" && $oldFilename != $filename)
                {
                    $oldFolder = "res/images/admin/".$adminID."/".$oldFilename;
                    if(file_exists($oldFolder))
                    {
                        unlink($oldFolder);
                    }
                }

                echo "<script type='text/javascript'>
                    alert('Admin is updated successfully!');
                    window.location.href = 'adminAdminView.php';
                    </script>";
            }else{
                echo "<script type='text/javascript'>
                    alert('Profile cannot be uploaded!');
                    window.location.href = 'adminAdminView.php';
                    </script>";
            }
		}
		else
		{
			echo "
				<form id='editForm' action='adminAdminAddEdit.php' method='POST'>
                    <input type='hidden' name='editAdmin' value='$adminID'>
                </form>

                <script>
                    alert('Unsuccessful Admin Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }
    else //if photo is not reuploaded and used the old profile
    {
        $sql = "update admin set username='$username', email='$email', phone='$phone', address='$address' where adminID=$adminID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Admin is updated successfully!');
                    window.location.href = 'adminAdminView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminAdminAddEdit.php' method='POST'>
                    <input type='hidden' name='editAdmin' value='$adminID'>
                </form>

                <script>
                    alert('Unsuccessful Admin Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }

}

/**
 * DELETE
 **/


if(isset($_POST["deleteAdmin"]))
{
    $deleteID = $_POST["deleteAdmin"];
    
    //to check whether main admin
    $sql = "select * from admin where adminID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $isMain = false;

    while($record = mysqli_fetch_array($result)){
        $isMain = $record["isMain"];
    }

    if($isMain)
    {
        echo "<script type='text/javascript'>
            alert('This is the main admin. The main admin cannot be deleted!!');
            window.location.href = 'adminAdminView.php';
            </script>";
    }else{
        $sql = "delete from admin where adminID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            deleteFolder("res/images/admin/$deleteID");
            echo "<script type='text/javascript'>
            alert('Admin Deletion is successful.');
            window.location.href = 'adminAdminView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Admin Deletion is not successful!!');
            window.location.href = 'adminAdminView.php';
            </script>";
        }
    }
    

}


/************************************************************************************************\
                                        #TEACHER
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertTeacher"]))
{
    //access data
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    $file_name = $_FILES["profile"]["name"];//get image name
    $temp = $_FILES["profile"]["tmp_name"];//store image in temporary space


    // check whether email is unique
    $sql = "select count(*) as unique_email from teacher where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0){
            echo "
                <script>
                    alert('This email is already used in the other account. Try with the different one.');
                    window.location.href = 'adminTeacherAddEdit.php';
                </script>
            ";
            return;
        }
    }

    // encrypt the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    //save in the database
    $sql = "insert into teacher(username, email, password, profile, phone, address) values('$username', '$email', '$password_hash', '$file_name', '$phone', '$address')";

    if(mysqli_query($con, $sql))
    {
        // select the lasted id to create new folder
        $sql = "select MAX(teacherID) as last_id from teacher";
        $result = mysqli_query($con, $sql);
        $id = "";

        while($record = mysqli_fetch_array($result)){
            $id = $record["last_id"];
        }

        $folder_path = "res/images/teacher/".$id;
        $folder = $folder_path."/".$file_name;//project directory for image where want to paste
        if(!file_exists($folder_path))
        {
            mkdir($folder_path, 0777, true);
        }
        if($file_name == "")
        {
            echo "
                <script>
                    alert('Teacher Insertion is successful.');
                    window.location.href = 'adminTeacherView.php';
                </script>
            ";
        }else{
            if(move_uploaded_file($temp, $folder))
            {
                echo "
                    <script>
                        alert('Teacher Insertion is successful.');
                        window.location.href = 'adminTeacherView.php';
                    </script>
                ";
            }else{
                echo "
                    <script>
                        alert('Image cannot upload.');
                        window.location.href = 'adminTeacherView.php';
                    </script>
                ";
            }
        }
        
    }else{
        echo "
                <script>
                    alert('Teacher insertion is unsuccessful!!');
                    window.location.href = 'adminTeacherAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editTeacher"]))
{
    $editID = $_POST["editTeacher"];
    echo "
        <form id='editForm' action='adminTeacherAddEdit.php' method='POST'>
            <input type='hidden' name='editTeacher' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the Teacher data into the database------*/
if(isset($_POST["updateTeacher"])){
    $teacherID = $_POST["teacherID"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    // check whether email is unique
    $sql = "select count(*) as unique_email, teacherID from teacher where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0 && $record["teacherID"] != $teacherID){
            echo "
                <form id='editForm' action='adminTeacherAddEdit.php' method='POST'>
                    <input type='hidden' name='editTeacher' value='$teacherID'>
                </form>

                <script>
                    alert('This email is already used in the other account. Try with the different one.');
                    document.getElementById('editForm').submit();
                </script>
            ";
            return;
        }
    }

    //check whether photo is reuploaded

    if(isset($_FILES["profile"]) && $_FILES["profile"]['error'] == 0)
    {
        $filename = $_FILES["profile"]['name']; //get image name
        $temp = $_FILES["profile"]['tmp_name']; //store image in temporary space

        $folder = "res/images/teacher/".$teacherID."/".$filename; //directory for image where you want to paste

        $oldFilename = "";

        // select old profile name
        $sql = "select profile from teacher where teacherID='$teacherID'";
        $result = mysqli_query($con, $sql);
        while($record = mysqli_fetch_array($result))
        {
            $oldFilename = $record["profile"];
        }

        // connect database and provide update query with new photo
        $sql = "update teacher set username='$username', email='$email', profile='$filename', phone='$phone', address='$address' where teacherID=$teacherID";
        if(mysqli_query($con, $sql))
		{
            if(move_uploaded_file($temp, $folder))
            {
                if($oldFilename != "" && $oldFilename != $filename)
                {
                    $oldFolder = "res/images/teacher/".$teacherID."/".$oldFilename;
                    if(file_exists($oldFolder))
                    {
                        unlink($oldFolder);
                    }
                }

                echo "<script type='text/javascript'>
                    alert('Teacher is updated successfully!');
                    window.location.href = 'adminTeacherView.php';
                    </script>";
            }else{
                echo "<script type='text/javascript'>
                    alert('Profile cannot be uploaded!');
                    window.location.href = 'adminTeacherView.php';
                    </script>";
            }
		}
		else
		{
			echo "
				<form id='editForm' action='adminTeacherAddEdit.php' method='POST'>
                    <input type='hidden' name='editTeacher' value='$teacherID'>
                </form>

                <script>
                    alert('Unsuccessful Teacher Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }
    else //if photo is not reuploaded and used the old profile
    {
        $sql = "update teacher set username='$username', email='$email', phone='$phone', address='$address' where teacherID=$teacherID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Teacher is updated successfully!');
                    window.location.href = 'adminTeacherView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminTeacherAddEdit.php' method='POST'>
                    <input type='hidden' name='editTeacher' value='$teacherID'>
                </form>

                <script>
                    alert('Unsuccessful Teacher Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }

}

/**
 * DELETE
 **/

if(isset($_POST["deleteTeacher"]))
{
    $deleteID = $_POST["deleteTeacher"];
    
    // to check can be deleted or not
    $sql = "select count(*) as totalClass from class where teacherID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $canDelete = true;

    while($record = mysqli_fetch_array($result))
    {
        if($record["totalClass"] > 0)
        {
            $canDelete = false;
        }
    }

    if($canDelete)
    {
        $sql = "delete from teacher where teacherID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            
            deleteFolder("res/images/teacher/$deleteID");
            echo "<script type='text/javascript'>
            alert('Teacher Deletion is successful.');
            window.location.href = 'adminTeacherView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Teacher Deletion is not successful!!');
            window.location.href = 'adminTeacherView.php';
            </script>";
        }
    }else{
        echo "<script type='text/javascript'>
            alert('This Teacher has classes. This cannot be deleted!!');
            window.location.href = 'adminTeacherView.php';
            </script>";
    }
    

}

/************************************************************************************************\
                                        #STUDENT
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertStudent"]))
{
    //access data
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    $file_name = $_FILES["profile"]["name"];//get image name
    $temp = $_FILES["profile"]["tmp_name"];//store image in temporary space


    // check whether email is unique
    $sql = "select count(*) as unique_email from student where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0){
            echo "
                <script>
                    alert('This email is already used in the other account. Try with the different one.');
                    window.location.href = 'adminStudentAddEdit.php';
                </script>
            ";
            return;
        }
    }

    // encrypt the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    //save in the database
    $sql = "insert into student(username, email, password, profile, phone, address) values('$username', '$email', '$password_hash', '$file_name', '$phone', '$address')";

    if(mysqli_query($con, $sql))
    {
        // select the lasted id to create new folder
        $sql = "select MAX(studentID) as last_id from student";
        $result = mysqli_query($con, $sql);
        $id = "";

        while($record = mysqli_fetch_array($result)){
            $id = $record["last_id"];
        }

        $folder_path = "res/images/student/".$id;
        $folder = $folder_path."/".$file_name;//project directory for image where want to paste
        if(!file_exists($folder_path))
        {
            mkdir($folder_path, 0777, true);
        }
        if($file_name == "")
        {
            echo "
                <script>
                    alert('Student Insertion is successful.');
                    window.location.href = 'adminStudentView.php';
                </script>
            ";
        }else{
            if(move_uploaded_file($temp, $folder))
            {
                echo "
                    <script>
                        alert('Student Insertion is successful.');
                        window.location.href = 'adminStudentView.php';
                    </script>
                ";
            }else{
                echo "
                    <script>
                        alert('Image cannot upload.');
                        window.location.href = 'adminStudentView.php';
                    </script>
                ";
            }
        }
        
    }else{
        echo "
                <script>
                    alert('Student insertion is unsuccessful!!');
                    window.location.href = 'adminStudentAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editStudent"]))
{
    $editID = $_POST["editStudent"];
    echo "
        <form id='editForm' action='adminStudentAddEdit.php' method='POST'>
            <input type='hidden' name='editStudent' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the Student data into the database------*/
if(isset($_POST["updateStudent"])){
    $studentID = $_POST["studentID"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    // check whether email is unique
    $sql = "select count(*) as unique_email, studentID from student where email='$email'";
    
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["unique_email"] > 0 && $record["studentID"] != $studentID){
            echo "
                <form id='editForm' action='adminStudentAddEdit.php' method='POST'>
                    <input type='hidden' name='editStudent' value='$studentID'>
                </form>

                <script>
                    alert('This email is already used in the other account. Try with the different one.');
                    document.getElementById('editForm').submit();
                </script>
            ";
            return;
        }
    }

    //check whether photo is reuploaded

    if(isset($_FILES["profile"]) && $_FILES["profile"]['error'] == 0)
    {
        $filename = $_FILES["profile"]['name']; //get image name
        $temp = $_FILES["profile"]['tmp_name']; //store image in temporary space

        $folder = "res/images/student/".$studentID."/".$filename; //directory for image where you want to paste

        $oldFilename = "";

        // select old profile name
        $sql = "select profile from student where studentID='$studentID'";
        $result = mysqli_query($con, $sql);
        while($record = mysqli_fetch_array($result))
        {
            $oldFilename = $record["profile"];
        }

        // connect database and provide update query with new photo
        $sql = "update student set username='$username', email='$email', profile='$filename', phone='$phone', address='$address' where studentID=$studentID";
        if(mysqli_query($con, $sql))
		{
            if(move_uploaded_file($temp, $folder))
            {
                if($oldFilename != "" && $oldFilename != $filename)
                {
                    $oldFolder = "res/images/student/".$studentID."/".$oldFilename;
                    if(file_exists($oldFolder))
                    {
                        unlink($oldFolder);
                    }
                }

                echo "<script type='text/javascript'>
                    alert('Student is updated successfully!');
                    window.location.href = 'adminStudentView.php';
                    </script>";
            }else{
                echo "<script type='text/javascript'>
                    alert('Profile cannot be uploaded!');
                    window.location.href = 'adminStudentView.php';
                    </script>";
            }
		}
		else
		{
			echo "
				<form id='editForm' action='adminStudentAddEdit.php' method='POST'>
                    <input type='hidden' name='editStudent' value='$studentID'>
                </form>

                <script>
                    alert('Unsuccessful Student Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }
    else //if photo is not reuploaded and used the old profile
    {
        $sql = "update student set username='$username', email='$email', phone='$phone', address='$address' where studentID=$studentID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Student is updated successfully!');
                    window.location.href = 'adminStudentView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminStudentAddEdit.php' method='POST'>
                    <input type='hidden' name='editStudent' value='$studentID'>
                </form>

                <script>
                    alert('Unsuccessful Student Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
    }

}

/**
 * DELETE
 **/


if(isset($_POST["deleteStudent"]))
{
    $deleteID = $_POST["deleteStudent"];
    
    // to check can be deleted or not
    $sql = "select count(*) as totalEnrollment from enrollment where studentID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $canDelete = true;

    while($record = mysqli_fetch_array($result))
    {
        if($record["totalEnrollment"] > 0)
        {
            $canDelete = false;
        }
    }

    if($canDelete)
    {
        $sql = "delete from student where studentID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            deleteFolder("res/images/student/$deleteID");
            echo "<script type='text/javascript'>
            alert('Student Deletion is successful.');
            window.location.href = 'adminStudentView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Student Deletion is not successful!!');
            window.location.href = 'adminStudentView.php';
            </script>";
        }
    }else{
        echo "<script type='text/javascript'>
            alert('This student has enrollments. This cannot be deleted!!');
            window.location.href = 'adminStudentView.php';
            </script>";
    }
    

}

/************************************************************************************************\
                                        #SEMESTERS
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertSemester"]))
{
    //access data
    $semester = $_POST["semester"];
    
    //save in the database
    $sql = "insert into semester(semester) values('$semester')";

    if(mysqli_query($con, $sql))
    {
        echo "
                <script>
                    alert('Semester Insertion is successful.');
                    window.location.href = 'adminSemesterView.php';
                </script>
            ";        
    }else{
        echo "
                <script>
                    alert('Semester insertion is unsuccessful!!');
                    window.location.href = 'adminSemesterAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editSemester"]))
{
    $editID = $_POST["editSemester"];
    echo "
        <form id='editForm' action='adminSemesterAddEdit.php' method='POST'>
            <input type='hidden' name='editSemester' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the Semester data into the database------*/
if(isset($_POST["updateSemester"])){
    $semesterID = $_POST["semesterID"];
    $semester = $_POST["semester"];

    // connect database and provide update query
    $sql = "update semester set semester='$semester' where semesterID=$semesterID";
    if(mysqli_query($con, $sql))
    {
        echo "<script type='text/javascript'>
                alert('Semester is updated successfully!');
                window.location.href = 'adminSemesterView.php';
                </script>";
    }
    else
    {
        echo "
            <form id='editForm' action='adminSemesterAddEdit.php' method='POST'>
                <input type='hidden' name='editSemester' value='$semesterID'>
            </form>

            <script>
                alert('Unsuccessful Semester Updation!!');
                document.getElementById('editForm').submit();
            </script>
        ";
    }
}

/**
 * DELETE
 **/


if(isset($_POST["deleteSemester"]))
{
    $deleteID = $_POST["deleteSemester"];
    
    // to check can be deleted or not
    $sql = "select count(*) as totalSemester from class where semesterID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $canDelete = true;

    while($record = mysqli_fetch_array($result))
    {
        if($record["totalSemester"] > 0)
        {
            $canDelete = false;
        }
    }

    if($canDelete)
    {
        $sql = "delete from semester where semesterID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            echo "<script type='text/javascript'>
            alert('Semester Deletion is successful.');
            window.location.href = 'adminSemesterView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Semester Deletion is not successful!!');
            window.location.href = 'adminSemesterView.php';
            </script>";
        }
    }else{
        echo "<script type='text/javascript'>
            alert('This Semester has classes. This cannot be deleted!!');
            window.location.href = 'adminSemesterView.php';
            </script>";
    }
    

}

/************************************************************************************************\
                                        #SUBJECTS
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertSubject"]))
{
    //access data
    $subjectCode = $_POST["subjectCode"];
    $subjectName = $_POST["subjectName"];

    //check whether email is unique
    $sql = "select count(*) as uniqueCode from subject where subjectCode='$subjectCode'";
    $result = mysqli_query($con, $sql);

    while($record = mysqli_fetch_array($result))
    {
        if($record["uniqueCode"] > 0)
        {
            echo "
                <script>
                    alert('This subject code has already exist. Please try with another code.');
                    window.location.href = 'adminSubjectAddEdit.php';
                </script>
            ";
            return 0;
        }
    }

    //save in the database
    $sql = "insert into subject(subjectCode, subjectName) values('$subjectCode', '$subjectName')";

    if(mysqli_query($con, $sql))
    {
        echo "
                <script>
                    alert('Student Insertion is successful.');
                    window.location.href = 'adminSubjectView.php';
                </script>
            ";        
    }else{
        echo "
                <script>
                    alert('Student insertion is unsuccessful!!');
                    window.location.href = 'adminSubjectAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editSubject"]))
{
    $editID = $_POST["editSubject"];
    echo "
        <form id='editForm' action='adminSubjectAddEdit.php' method='POST'>
            <input type='hidden' name='editSubject' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the subject data into the database------*/
if(isset($_POST["updateSubject"])){
    $subjectID = $_POST["subjectID"];
    $subjectCode = $_POST["subjectCode"];
    $subjectName = $_POST["subjectName"];

    //check whether email is unique
    $sql = "select count(*) as uniqueCode, subjectID from subject where subjectCode='$subjectCode'";
    $result = mysqli_query($con, $sql);

    while($record = mysqli_fetch_array($result))
    {
        if($record["uniqueCode"] > 0 && $record["subjectID"] != $subjectID)
        {
            echo "
                <script>
                    alert('This subject code has already exist. Please try with another code.');
                    window.location.href = 'adminSubjectAddEdit.php';
                </script>
            ";
            return 0;
        }
    }

        // connect database and provide update query
        $sql = "update subject set subjectCode='$subjectCode', subjectName='$subjectName' where subjectID=$subjectID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Subject is updated successfully!');
                    window.location.href = 'adminSubjectView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminSubjectAddEdit.php' method='POST'>
                    <input type='hidden' name='editSubject' value='$subjectID'>
                </form>

                <script>
                    alert('Unsuccessful Subject Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
}

/**
 * DELETE
 **/


if(isset($_POST["deleteSubject"]))
{
    $deleteID = $_POST["deleteSubject"];
    
    // to check can be deleted or not
    $sql = "select count(*) as totalClass from class where subjectID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $canDelete = true;

    while($record = mysqli_fetch_array($result))
    {
        if($record["totalClass"] > 0)
        {
            $canDelete = false;
        }
    }

    if($canDelete)
    {
        $sql = "delete from subject where subjectID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            echo "<script type='text/javascript'>
            alert('Subject Deletion is successful.');
            window.location.href = 'adminSubjectView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Subject Deletion is not successful!!');
            window.location.href = 'adminSubjectView.php';
            </script>";
        }
    }else{
        echo "<script type='text/javascript'>
            alert('This subject has classes. This cannot be deleted!!');
            window.location.href = 'adminSubjectView.php';
            </script>";
    }
    

}

/************************************************************************************************\
                                        #CLASSES
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertClass"]))
{
    //access data
    $subjectID = $_POST["subject"];
    $session = $_POST["session"];
    $teacherID = $_POST["teacher"];
    $duration = $_POST["duration"];
    $time = $_POST["time"];
    $days = $_POST["days"];
    $semesterID = $_POST["semesterID"];
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];

    //save in the database
    $sql = "insert into class(subjectID, session, teacherID, duration, time, days, semesterID, startDate, endDate) values('$subjectID', '$session', '$teacherID', '$duration', '$time', '$days', '$semesterID', '$startDate', '$endDate')";

    if(mysqli_query($con, $sql))
    {
        echo "
                <script>
                    alert('Class Insertion is successful.');
                    window.location.href = 'adminClassView.php';
                </script>
            ";        
    }else{
        echo "
                <script>
                    alert('Class insertion is unsuccessful!!');
                    window.location.href = 'adminClassAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editClass"]))
{
    $editID = $_POST["editClass"];
    echo "
        <form id='editForm' action='adminClassAddEdit.php' method='POST'>
            <input type='hidden' name='editClass' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the class data into the database------*/
if(isset($_POST["updateClass"])){
    $classID = $_POST["classID"];
    $subjectID = $_POST["subject"];
    $session = $_POST["session"];
    $teacherID = $_POST["teacher"];
    $duration = $_POST["duration"];
    $time = $_POST["time"];
    $days = $_POST["days"];
    $semesterID = $_POST["semesterID"];
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];

        // connect database and provide update query
        $sql = "update class set subjectID='$subjectID', session='$session', teacherID='$teacherID', duration='$duration', time='$time', days='$days', semesterID='$semesterID', startDate='$startDate', endDate='$endDate' where classID=$classID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Class is updated successfully!');
                    window.location.href = 'adminClassView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminClassAddEdit.php' method='POST'>
                    <input type='hidden' name='editClass' value='$classID'>
                </form>

                <script>
                    alert('Unsuccessful Class Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
}

/**
 * DELETE
 **/


if(isset($_POST["deleteClass"]))
{
    $deleteID = $_POST["deleteClass"];
    
    // to check can be deleted or not
    $sql = "select count(*) as totalEnrollment from enrollment where classID='$deleteID'";
    $result = mysqli_query($con, $sql);
    $canDelete = true;

    while($record = mysqli_fetch_array($result))
    {
        if($record["totalEnrollment"] > 0)
        {
            $canDelete = false;
        }
    }

    if($canDelete)
    {
        $sql = "delete from class where classID=$deleteID";
        if(mysqli_query($con, $sql))
        {
            echo "<script type='text/javascript'>
            alert('Class Deletion is successful.');
            window.location.href = 'adminClassView.php';
            </script>";
        }else{
            echo "<script type='text/javascript'>
            alert('Class Deletion is not successful!!');
            window.location.href = 'adminClassView.php';
            </script>";
        }
    }else{
        echo "<script type='text/javascript'>
            alert('This class has enrollments. This cannot be deleted!!');
            window.location.href = 'adminClassView.php';
            </script>";
    }
}

/************************************************************************************************\
                                        #ENROLLMENT
\************************************************************************************************/

/**
 * INSERT
 **/
if(isset($_POST["insertEnrollment"]))
{
    //access data
    $classID = $_POST["class"];
    $studentID = $_POST["student"];
    $enrollDate = $_POST["enrollDate"];

    //save in the database
    $sql = "insert into enrollment(classID, studentID, enrollDate) values('$classID', '$studentID', '$enrollDate')";

    if(mysqli_query($con, $sql))
    {
        echo "
                <script>
                    alert('Enrollment Insertion is successful.');
                    window.location.href = 'adminEnrollmentView.php';
                </script>
            ";        
    }else{
        echo "
                <script>
                    alert('Enrollment insertion is unsuccessful!!');
                    window.location.href = 'adminEnrollmentAddEdit.php';
                </script>
            ";
    }
}

/**
 * EDIT
 **/

/*------Navigate to edit page------*/
if(isset($_POST["editEnrollment"]))
{
    $editID = $_POST["editEnrollment"];
    echo "
        <form id='editForm' action='adminEnrollmentAddEdit.php' method='POST'>
            <input type='hidden' name='editEnrollment' value='$editID'>
        </form>

        <script>
            document.getElementById('editForm').submit();
        </script>
    ";

}

/*------Update the enrollment data into the database------*/
if(isset($_POST["updateEnrollment"])){
    $enrollmentID = $_POST["enrollmentID"];
    $classID = $_POST["class"];
    $studentID = $_POST["student"];
    $enrollDate = $_POST["enrollDate"];

        // connect database and provide update query
        $sql = "update enrollment set classID='$classID', studentID='$studentID', enrollDate='$enrollDate' where enrollmentID=$enrollmentID";
        if(mysqli_query($con, $sql))
		{
            echo "<script type='text/javascript'>
                    alert('Enrollment is updated successfully!');
                    window.location.href = 'adminEnrollmentView.php';
                    </script>";
		}
		else
		{
			echo "
				<form id='editForm' action='adminEnrollmentAddEdit.php' method='POST'>
                    <input type='hidden' name='editEnrollment' value='$enrollmentID'>
                </form>

                <script>
                    alert('Unsuccessful Enrollment Updation!!');
                    document.getElementById('editForm').submit();
                </script>
			";
		}
}

/**
 * DELETE
 **/


if(isset($_POST["deleteEnrollment"]))
{
    $deleteID = $_POST["deleteEnrollment"];
    
    $sql = "delete from enrollment where enrollmentID=$deleteID";
    if(mysqli_query($con, $sql))
    {
        echo "<script type='text/javascript'>
        alert('Enrollment Deletion is successful.');
        window.location.href = 'adminEnrollmentView.php';
        </script>";
    }else{
        echo "<script type='text/javascript'>
        alert('Enrollment Deletion is not successful!!');
        window.location.href = 'adminEnrollmentView.php';
        </script>";
    }
}


/*------ FUNCTION FOR FOLDER DELETION ------*/
function deleteFolder($folder) {
    if (!is_dir($folder)) return;

    $files = scandir($folder);
    foreach ($files as $file) {
        if ($file == '.' || $file == '..'){
            continue;
        }

        $filePath = $folder . '/' . $file;
        if (is_dir($filePath)) {
            deleteFolder($filePath);
        } else {
            unlink($filePath);
        }
    }
    rmdir($folder);
}

?>