<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminStudent";
    $_SESSION["activeTitle"] = "Students";
    include("res/admin/nav.php");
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
                <button onclick="return searchValidation();" type="submit" class="search-btn" name="searchStudent">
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
            <a href="adminStudentAddEdit.php" class="add-btn" title="Create New Student">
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

                            if(isset($_POST["searchStudent"]))
                            {
                                $type = $_POST["searchType"];
                                $text = $_POST["searchText"];

                                $sql = "select * from student where $type LIKE '%$text%'";

                            }else{
                                $sql = "select * from student";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["studentID"];
                                $profile = $record["profile"];
                                $username = $record["username"];
                                $email = $record["email"];
                                $phone = $record["phone"];
                                $address = $record["address"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$id</td>
                                        <td data-label='Profile'><img class='tableProfile' src='res/images/student/$id/$profile' alt='Profile'></td>
                                        <td data-label='Name'>$username</td>
                                        <td data-label='Email'>$email</td>
                                        <td data-label='Phone'>$phone</td>
                                        <td data-label='Address'>$address</td>
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editStudent' title='Edit' value=$id>
                                                    <span class='material-symbols-sharp'> person_edit </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteStudent' onclick='return confirm(\"Are you sure to delete Student?\");' title='Delete' value=$id>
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