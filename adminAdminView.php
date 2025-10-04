<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminAdmin";
    $_SESSION["activeTitle"] = "Administrator";
    include("res/admin/nav.php");
?>

    <!-- 
		- #ADMIN SEARCH CONTAINER
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value=""<?php echo !isset($_POST["searchAdmin"]) ? "selected" : "" ?>>Select Type....</option>
                <option value="adminID" <?php echo (isset($_POST["searchAdmin"]) && $_POST["searchType"] == "adminID" ? "selected" : "") ?>>ID</option>
                <option value="username" <?php echo (isset($_POST["searchAdmin"]) && $_POST["searchType"] == "username" ? "selected" : "") ?>>Username</option>
                <option value="email" <?php echo (isset($_POST["searchAdmin"]) && $_POST["searchType"] == "email" ? "selected" : "") ?>>Email</option>
                <option value="phone" <?php echo (isset($_POST["searchAdmin"]) && $_POST["searchType"] == "phone" ? "selected" : "") ?>>Phone</option>
                <option value="address" <?php echo (isset($_POST["searchAdmin"]) && $_POST["searchType"] == "address" ? "selected" : "") ?>>Address</option>
                </select>
                <input type="text" class="searchText" name="searchText" id="searchText" placeholder="Enter to search.."  value="<?php echo (isset($_POST["searchAdmin"]) ? $_POST["searchText"] : "") ?>">
                <button onclick="return searchValidation();" type="submit" class="search-btn" name="searchAdmin">
                    <span class='material-symbols-sharp'> search </span>
                </button>
                <button type="submit" class="refresh-btn" name="refreshAdmin">
                    <span class='material-symbols-sharp'> refresh </span>
                </button>
            </div>
        </form>
    </div>
        
    <!-- 
		- #ADMIN TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Admins</h2>
            </div>
            <?php 
                if($_SESSION["isMain"])
                {
                    echo "
                        <a href='adminAdminAddEdit.php' class='add-btn' title='Create New Admin'>
                            <span class='material-symbols-sharp'> person_add </span>
                        </a>
                    ";
                }
            ?>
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
                            <?php 
                                if($_SESSION["isMain"])
                                {
                                    echo "
                                        <th>Action</th>
                                    ";
                                }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchAdmin"]))
                            {
                                $type = $_POST["searchType"];
                                $text = $_POST["searchText"];

                                $sql = "select * from admin where $type LIKE '%$text%'";

                            }else{
                                $sql = "select * from admin";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["adminID"];
                                $profile = $record["profile"];
                                $username = $record["username"];
                                $email = $record["email"];
                                $phone = $record["phone"];
                                $address = $record["address"];
                                $isMain = $record["isMain"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$id</td>
                                        <td data-label='Profile'><img class='tableProfile' src='res/images/admin/$id/$profile' alt='Profile'></td>
                                        <td data-label='Name'>$username
                                    ";
                                    if($isMain)
                                    {
                                        echo "
                                            (Main)</td>
                                        <td data-label='Email'>$email
                                        <td data-label='Phone'>$phone</td>
                                        <td data-label='Address'>$address</td>
                                        ";
                                    }else{
                                        echo "
                                            </td>
                                            <td data-label='Email'>$email</td>
                                            <td data-label='Phone'>$phone</td>
                                            <td data-label='Address'>$address</td>
                                        ";
                                    }

                                    if($_SESSION["isMain"]){
                                        echo "
                                            <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editAdmin' title='Edit' value=$id>
                                                    <span class='material-symbols-sharp'> person_edit </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteAdmin' onclick='return confirm(\"Are you sure to delete this Admin?\");' title='Delete' value=$id>
                                                    <span class='material-symbols-sharp'> person_remove </span>
                                                </button>
                                            </div>
                                        </td>
                                        ";
                                    }
                                    echo "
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