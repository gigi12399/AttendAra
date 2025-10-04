<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminTeacher";
    $_SESSION["activeTitle"] = "Teachers";
    include("res/admin/nav.php");
?>

    <!-- 
		- #Teacher Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value=""<?php echo !isset($_POST["searchTeacher"]) ? "selected" : "" ?>>Select Type....</option>
                <option value="teacherID" <?php echo (isset($_POST["searchTeacher"]) && $_POST["searchType"] == "teacherID" ? "selected" : "") ?>>ID</option>
                <option value="username" <?php echo (isset($_POST["searchTeacher"]) && $_POST["searchType"] == "username" ? "selected" : "") ?>>Username</option>
                <option value="email" <?php echo (isset($_POST["searchTeacher"]) && $_POST["searchType"] == "email" ? "selected" : "") ?>>Email</option>
                <option value="phone" <?php echo (isset($_POST["searchTeacher"]) && $_POST["searchType"] == "phone" ? "selected" : "") ?>>Phone</option>
                <option value="address" <?php echo (isset($_POST["searchTeacher"]) && $_POST["searchType"] == "address" ? "selected" : "") ?>>Address</option>
                </select>
                <input type="text" class="searchText" name="searchText" id="searchText" placeholder="Enter to search.."  value="<?php echo (isset($_POST["searchTeacher"]) ? $_POST["searchText"] : "") ?>">
                <button onclick="return searchValidation();" type="submit" class="search-btn" name="searchTeacher">
                    <span class='material-symbols-sharp'> search </span>
                </button>
                <button type="submit" class="refresh-btn" name="refreshTeacher">
                    <span class='material-symbols-sharp'> refresh </span>
                </button>
            </div>
        </form>
    </div>
        
    <!-- 
		- #TEACHER TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Teachers</h2>
            </div>
            <a href="adminTeacherAddEdit.php" class="add-btn" title="Create New Teacher">
                <span class="material-symbols-sharp"> person_add </span>
            </a>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchTeacher"]))
                            {
                                $type = $_POST["searchType"];
                                $text = $_POST["searchText"];

                                $sql = "select * from teacher where $type LIKE '%$text%'";

                            }else{
                                $sql = "select * from teacher";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["teacherID"];
                                $profile = $record["profile"];
                                $username = $record["username"];
                                $email = $record["email"];
                                $phone = $record["phone"];
                                $address = $record["address"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$id</td>
                                        <td data-label='Profile'><img class='tableProfile' src='res/images/teacher/$id/$profile' alt='Profile'></td>
                                        <td data-label='Name'>$username</td>
                                        <td data-label='Email'>$email</td>
                                        <td data-label='Phone'>$phone</td>
                                        <td data-label='Address'>$address</td>
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editTeacher' title='Edit' value=$id>
                                                    <span class='material-symbols-sharp'> person_edit </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteTeacher' onclick='return confirm(\"Are you sure to delete Teacher?\");' title='Delete' value=$id>
                                                    <span class='material-symbols-sharp'> person_remove </span>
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