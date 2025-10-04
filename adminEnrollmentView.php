<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminEnrollment";
    $_SESSION["activeTitle"] = "Enrollments";
    include("res/admin/nav.php");
?>

    <!-- 
		- #Enrollment Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value="enrollDate">Enrollment Date</option>
                </select>
                <input type="date" class="searchText" name="searchDate">
                

                <select id="searchByClass" name="searchByClass" class="searchType">
                <option value="">Search by Class...</option>
                <?php
                $sql = "select * 
                        from class 
                        inner join subject on class.subjectID = subject.subjectID
                        inner join teacher on class.teacherID = teacher.teacherID";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value='".$record["classID"]."'>".$record["subjectCode"]."(".$record["session"].")</option>";
                }
                ?>
                </select>
                
                <select id="searchByStudent" name="searchByStudent" class="searchType">
                <option value="">Search by Student...</option>
                <?php
                $sql = "select * from student";
                $result = mysqli_query($con, $sql);
                while($record = mysqli_fetch_array($result))
                {
                    echo "<option value='".$record["studentID"]."'>".$record["username"]."</option>";
                }
                ?>
                </select>
                <div class="grid-search-btn">
                    <button onclick="return searchValidation2();" type="submit" class="search-btn" name="searchEnrollment">
                        <span class='material-symbols-sharp'> search </span>
                    </button>
                    <button type="submit" class="refresh-btn" name="refreshEnrollment">
                        <span class='material-symbols-sharp'> refresh </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
        
    <!-- 
		- #ENROLLMENT TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Enrollments</h2>
            </div>
            <a href="adminEnrollmentAddEdit.php" class="add-btn" title="Create New Enrollment">
                <span class="material-symbols-sharp"> library_add </span>
            </a>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table" style="overflow-x: auto;">
                    <thead>
                        <tr>
                            <th>Enrollment ID</th>
                            <th>Class</th>
                            <th>Student</th>
                            <th>Enrollment Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchEnrollment"]))
                            {

                                $whereClauses = [];
                                
                                if (!empty($_POST["searchDate"])) {
                                    $type = mysqli_real_escape_string($con, $_POST["searchType"]);
                                    $searchDate = mysqli_real_escape_string($con, $_POST["searchDate"]);
                                    $whereClauses[] = "$type= '$searchDate'";
                                }

                                if (!empty($_POST["searchByClass"])) {
                                    $classID = mysqli_real_escape_string($con, $_POST["searchByClass"]);
                                    $whereClauses[] = "enrollment.classID = '$classID'";
                                }

                                if (!empty($_POST["searchByStudent"])) {
                                    $studentID = mysqli_real_escape_string($con, $_POST["searchByStudent"]);
                                    $whereClauses[] = "enrollment.studentID = '$studentID'";
                                }

                                $whereSQL = "";
                                if (count($whereClauses) > 0) {
                                    $whereSQL = "WHERE " . implode(" AND ", $whereClauses);
                                }

                                $sql = "
                                select * 
                                from enrollment 
                                inner join class on enrollment.classID = class.classID
                                inner join subject on class.subjectID = subject.subjectID
                                inner join student on enrollment.studentID = student.studentID
                                $whereSQL
                                order by enrollmentID";

                            }else{
                                $sql = "select * 
                                from enrollment 
                                inner join class on enrollment.classID = class.classID
                                inner join subject on class.subjectID = subject.subjectID
                                inner join student on enrollment.studentID = student.studentID
                                order by enrollmentID";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $enrollmentID = $record["enrollmentID"];
                                $subject = $record["subjectCode"];
                                $session = $record["session"];
                                $student = $record["username"];
                                $enrollDate = $record["enrollDate"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$enrollmentID</td>
                                        <td data-label='Class'>$subject($session)</td>
                                        <td data-label='Student'>$student</td>
                                        <td data-label='Enrollment Date'>$enrollDate</td>
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editEnrollment' title='Edit' value=$enrollmentID>
                                                    <span class='material-symbols-sharp'> edit_square </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteEnrollment' onclick='return confirm(\"Are you sure to delete Enrollment?\");' title='Delete' value=$enrollmentID>
                                                    <span class='material-symbols-sharp'> delete </span>
                                                </button>
                                            </div>
                                        </td>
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
    include('res/admin/footer.php')
?>