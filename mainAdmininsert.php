<?php
    include("DBconnect.php");
    $isExist = false;
    $sql = "select count(*) as totalAdmin from admin";
    $result = mysqli_query($con, $sql);
    while($record = mysqli_fetch_array($result))
    {
        if($record["totalAdmin"] > 0)
        {
            $isExist = true;
        }
    }

    if(!$isExist)
    {
        $password = "mainAdmin123";
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        //save in the database
        $sql = "insert into admin(adminID, username, email, password, profile, phone, address, isMain) values(1, 'Scarlett', 'theingimyint12399@gmail.com', '$password_hash', 'profile5.jpg', '098765432', 'Yangon', true)";
        mysqli_query($con, $sql);
    }
?>