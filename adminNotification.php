<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "adminNotification";
    $_SESSION["activeTitle"] = "Notifications";
    include("res/admin/nav.php");

    $role_id = $_SESSION["activeID"];
    $updateNotiSql = "update notification set seen = 1 where role = 'admin' and role_id = $role_id";
    mysqli_query($con, $updateNotiSql);

    // Notification VIEW

    $selectNotiSql = "select * from notification where seen = 1 and role = 'admin' and role_id = $role_id order by id desc";
    $selectNotiResult = mysqli_query($con, $selectNotiSql);
    while($selectNotiData = mysqli_fetch_array($selectNotiResult)){
        $notification = $selectNotiData["notification"];
        $sendDate = $selectNotiData["sendDate"];
        echo "
            <div class='notiContainer'>
                <p>$notification</p><br><br>
                <small>Sending Date: $sendDate</small>
            </div>
        ";
    }


?>        
    
	

<?php
    include('res/admin/footer.php')
?>