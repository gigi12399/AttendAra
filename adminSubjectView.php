<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminSubject";
    $_SESSION["activeTitle"] = "Subjects";
    include("res/admin/nav.php");
?>

    <!-- 
		- #Subject Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value=""<?php echo !isset($_POST["searchSubject"]) ? "selected" : "" ?>>Select Type....</option>
                <option value="subjectCode" <?php echo (isset($_POST["searchSubject"]) && $_POST["searchType"] == "subjectCode" ? "selected" : "") ?>>Code</option>
                <option value="subjectName" <?php echo (isset($_POST["searchSubject"]) && $_POST["searchType"] == "subjectName" ? "selected" : "") ?>>Subject</option>
                </select>
                <input type="text" class="searchText" name="searchText" id="searchText" placeholder="Enter to search.."  value="<?php echo (isset($_POST["searchSubject"]) ? $_POST["searchText"] : "") ?>">
                <button onclick="return searchValidation();" type="submit" class="search-btn" name="searchSubject">
                    <span class='material-symbols-sharp'> search </span>
                </button>
                <button type="submit" class="refresh-btn" name="refreshSubject">
                    <span class='material-symbols-sharp'> refresh </span>
                </button>
            </div>
        </form>
    </div>
        
    <!-- 
		- #SUBJECT TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Subjects</h2>
            </div>
            <a href="adminSubjectAddEdit.php" class="add-btn" title="Create New Subject">
                <span class="material-symbols-sharp"> library_add </span>
            </a>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Subject</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchSubject"]))
                            {
                                $type = $_POST["searchType"];
                                $text = $_POST["searchText"];

                                $sql = "select * from subject where $type LIKE '%$text%'";

                            }else{
                                $sql = "select * from subject";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["subjectID"];
                                $code = $record["subjectCode"];
                                $subject = $record["subjectName"];
                                echo "
                                    <tr>
                                        <td data-label='ID'>$id</td>
                                        <td data-label='Name'>$code</td>
                                        <td data-label='Email'>$subject</td>
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editSubject' title='Edit' value=$id>
                                                    <span class='material-symbols-sharp'> edit_square </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteSubject' onclick='return confirm(\"Are you sure to delete Subject?\");' title='Delete' value=$id>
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