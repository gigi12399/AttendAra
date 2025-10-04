<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "teacherNotification";
    $_SESSION["activeTitle"] = "Notifications";
    include("res/teacher/nav.php");

    $role_id = $_SESSION["activeID"];
    $updateNotiSql = "update notification set seen = 1 where role = 'teacher' and role_id = $role_id";
    mysqli_query($con, $updateNotiSql);

    // Notification view

    $selectNotiSql = "select * from notification where seen = 1 and role = 'teacher' and role_id = $role_id order by id desc";
    $selectNotiResult = mysqli_query($con, $selectNotiSql);
    while($selectNotiData = mysqli_fetch_array($selectNotiResult)){
        $notification = $selectNotiData["notification"];
        echo "
            <div class='notiContainer'>
                <p>$notification</p>
            </div>
        ";
    }


?>        
    
	

<?php
    include('res/teacher/footer.php')
?>