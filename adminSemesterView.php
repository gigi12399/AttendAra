<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminSemester";
    $_SESSION["activeTitle"] = "Semesters";
    include("res/admin/nav.php");
?>
    <!-- 
		- #Semester Search Container
	-->
    <div class="searchContainer">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
            <div class="search">
                <select id="searchType" name="searchType" class="searchType">
                <option value=""<?php echo !isset($_POST["searchSemester"]) ? "selected" : "" ?>>Select Type....</option>
                <option value="semesterID" <?php echo (isset($_POST["searchSemester"]) && $_POST["searchType"] == "semesterID" ? "selected" : "") ?>>Semester ID</option>
                <option value="semester" <?php echo (isset($_POST["searchSemester"]) && $_POST["searchType"] == "semester" ? "selected" : "") ?>>Semester</option>
                </select>
                <input type="text" class="searchText" name="searchText" id="searchText" placeholder="Enter to search.."  value="<?php echo (isset($_POST["searchSemester"]) ? $_POST["searchText"] : "") ?>">
                <button onclick="return searchValidation();" type="submit" class="search-btn" name="searchSemester">
                    <span class='material-symbols-sharp'> search </span>
                </button>
                <button type="submit" class="refresh-btn" name="refreshSubject">
                    <span class='material-symbols-sharp'> refresh </span>
                </button>
            </div>
        </form>
    </div>
        
    <!-- 
		- #SEMESTER TABLE VIEW
	-->
	<section class="view-table-container">
        <div class="view-table-header">
            <div>
                <h2>View For All Semesters</h2>
            </div>
            <a href="adminSemesterAddEdit.php" class="add-btn" title="Create New Semester">
                <span class="material-symbols-sharp"> library_add </span>
            </a>
        </div>

        <div class="view-table-body">
            <form action="manage.php" method="post">
                <table class="view-table">
                    <thead>
                        <tr>
                            <th>Semester ID</th>
                            <th>Semester</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 

                            $sql = "";

                            if(isset($_POST["searchSemester"]))
                            {
                                $type = $_POST["searchType"];
                                $text = $_POST["searchText"];

                                $sql = "select * from semester where $type LIKE '%$text%'";

                            }else{
                                $sql = "select * from semester";
                            }

                            $result = mysqli_query($con, $sql);

                            while ($record = mysqli_fetch_array($result)) {
                                $id = $record["semesterID"];
                                $semester = $record["semester"];
                                echo "
                                    <tr>
                                        <td data-label='Semester ID'>$id</td>
                                        <td data-label='Semester'>$semester</td>
                                        <td data-label='Action'>
                                            <div class='grid-view-btn'>
                                                <button class='edit-btn view-btn has-before' type='submit' name='editSemester' title='Edit' value=$id>
                                                    <span class='material-symbols-sharp'> edit_square </span>
                                                </button>
                                                <button class='delete-btn view-btn has-before' type='submit' name='deleteSemester' onclick='return confirm(\"Are you sure to delete Semester?\");' title='Delete' value=$id>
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