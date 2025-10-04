<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "teacherStudent";
    $_SESSION["activeTitle"] = "Students";
    include("res/teacher/nav.php");
    $activeID = $_SESSION['activeID'];
?>

    <!-- 
		- #Student Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value=""<?php echo !isset($_POST["searchStudent"]) ? "selected" : "" ?>>Select Type....</option>
                <option value="studentID" <?php echo (isset($_POST["searchStudent"]) && $_POST["searchType"] == "studentID" ? "selected" : "") ?>>ID</option>
                <option value="username" <?php echo (isset($_POST["searchStudent"]) && $_POST["searchType"] == "username" ? "selected" : "") ?>>Username</option>
                <option value="email" <?php echo (isset($_POST["searchStudent"]) && $_POST["searchType"] == "email" ? "selected" : "") ?>>Email</option>
                <option value="phone" <?php echo (isset($_POST["searchStudent"]) && $_POST["searchType"] == "phone" ? "selected" : "") ?>>Phone</option>
                <option value="address" <?php echo (isset($_POST["searchStudent"]) && $_POST["searchType"] == "address" ? "selected" : "") ?>>Address</option>
                </select>
                <input type="text" class="searchText" name="searchText" id="searchText" placeholder="Enter to search.."  value="<?php echo (isset($_POST["searchStudent"]) ? $_POST["searchText"] : "") ?>">
                <select id="searchByClass" name="searchByClass" class="searchType">
                    <option value="">Search by Class...</option>
                    <?php
                    $sql = "select * 
                            from class 
                            inner join subject on class.subjectID = subject.subjectID
                            inner join teacher on class.teacherID = teacher.teacherID
                            where class.teacherID = '$activeID'";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value='".$record["classID"]."'>".$record["subjectCode"]."(".$record["session"].")</option>";
                }
                ?>
                </select>
                <button onclick="return searchValidation3();" type="submit" class="search-btn" name="searchStudent">
                    <span class='material-symbols-sharp'> search </span>
                </button>
                <button type="submit" class="refresh-btn" name="refreshStudent">
                    <span class='material-symbols-sharp'> refresh </span>
                </button>
            </div>
        </form>
    </div>
        
    <!-- 
		- #STUDENT TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Students</h2>
            </div>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchStudent"]))
                            {
                                if (!empty($_POST["searchType"]) && !empty($_POST["searchText"])) {
                                    $type = $_POST["searchType"];
                                    $text = $_POST["searchText"];

                                    $sql = "select student.*, subject.subjectCode, class.session from student
                                    inner join enrollment on student.studentID = enrollment.studentID
                                    inner join class on enrollment.classID = class.classID
                                    inner join teacher on class.teacherID = teacher.teacherID
                                    inner join subject on subject.subjectID = class.subjectID
                                    where teacher.teacherID = '$activeID' and student.$type LIKE '%$text%'";
                                }

                                if(!empty($_POST["searchByClass"])){
                                    $class = $_POST["searchByClass"];

                                    $sql = "select student.*, subject.subjectCode, class.session from student
                                    inner join enrollment on student.studentID = enrollment.studentID
                                    inner join class on enrollment.classID = class.classID
                                    inner join teacher on class.teacherID = teacher.teacherID
                                    inner join subject on subject.subjectID = class.subjectID
                                    where teacher.teacherID = '$activeID' and class.classID = '$class'";
                                }
                                
                            }else{
                                $sql = "select student.*, subject.subjectCode, class.session from student
                                inner join enrollment on student.studentID = enrollment.studentID
                                inner join class on enrollment.classID = class.classID
                                inner join teacher on class.teacherID = teacher.teacherID
                                inner join subject on subject.subjectID = class.subjectID
                                where teacher.teacherID = '$activeID'";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["studentID"];
                                $profile = $record["profile"];
                                $username = $record["username"];
                                $subjectCode = $record["subjectCode"];
                                $session = $record["session"];
                                $email = $record["email"];
                                $phone = $record["phone"];
                                $address = $record["address"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$id</td>
                                        <td data-label='Profile'><img class='tableProfile' src='res/images/student/$id/$profile' alt='Profile'></td>
                                        <td data-label='Name'>$username</td>
                                        <td data-label='Class'>$subjectCode ($session)</td>
                                        <td data-label='Email'>$email</td>
                                        <td data-label='Phone'>$phone</td>
                                        <td data-label='Address'>$address</td>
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
    include('res/teacher/footer.php')
?>