<?php
include("DBconnect.php");
session_start();


if(isset($_GET["uploadToken"])){
    $uploadToken = $_GET["uploadToken"];

    $uploadTokenHash = hash("sha256", $uploadToken);

    //checking upload token status
    $checkUploadTokenSql = "select count(*) as isExist, status from upload_qr_token where uploadToken = '$uploadTokenHash'";
    $result = mysqli_query($con, $checkUploadTokenSql);
    $isPending = false;

    while($record = mysqli_fetch_array($result)){
        if($record["isExist"] < 1)
        {
            echo "<script type='text/javascript'>alert('Uploaded Token is not found!!');</script>";

            echo "<script type='text/javascript'>
                    window.location.href = '../studentDashboard.php';
                </script>";
        }
        if($record["status"] == "uploaded")
        {
            echo "<script type='text/javascript'>alert('Uploaded Token has already used!!');</script>";

            echo "<script type='text/javascript'>
                    window.location.href = '../studentDashboard.php';
                </script>";
        }
        
        if($record["isExist"] == 1 && $record["status"] == "pending")
        {
            $isPending = true;
        }
    }

    if($isPending){
        //updating status in upload_qr_token table
        $updateUploadQRTokenSql = "update upload_qr_token set status = 'uploaded' where uploadToken = '$uploadTokenHash'";
        mysqli_query($con, $updateUploadQRTokenSql);
    }
    
    $token = $_GET["token"];
    $classID = $_GET["classID"];

    $tokenHash = hash("sha256", $token);
    // check the token in the class attendance token table
    $sql = "select * from class_attendance_token where classID = '$classID' and token = '$tokenHash'";
    $result = mysqli_query($con, $sql);

    $classAttendance = $result->fetch_assoc();

    if($classAttendance === null){
        echo "<script type='text/javascript'>alert('Token not found!!');</script>";

        echo "<script type='text/javascript'>
                window.location.href = '../studentDashboard.php';
            </script>";
    }

    if(strtotime($classAttendance["expired_at"]) <= time()){
        echo "<script type='text/javascript'>alert('Token has expired!!');</script>";

        echo "<script type='text/javascript'>
                window.location.href = '../studentDashboard.php';
            </script>";
    }


    $classDateID = $classAttendance["classDateID"];
    $studentID = $_SESSION["activeID"];
    $registered_at = date("Y-m-d H:i:s");


    //check whether the attendance has already got by the student
    $checkSql = "select count(*) as isExist, status from attendance where classDateID = '$classDateID' and studentID = '$studentID'";
    $result = mysqli_query($con, $checkSql);

    while($record = mysqli_fetch_array($result)){
        if($record["isExist"] == 1 && $record["status"] == "present")
        {
            echo "<script type='text/javascript'>alert('You have already got your attendance for today class!!');</script>";

            echo "<script type='text/javascript'>
                    window.location.href = '../studentDashboard.php';
                </script>";
        }
    }

    // update attendance in the attendance table
    $updateSql = "update attendance set registered_at = '$registered_at', status = 'present' 
    where classDateID = '$classDateID' and studentID = '$studentID'";

    if(mysqli_query($con, $updateSql)){
        echo "<script type='text/javascript'>alert('You got your attendance successfully for today class.');</script>";

        echo "<script type='text/javascript'>
                    window.location.href = '../studentDashboard.php';
            </script>";
    }

}else{
    echo "<script type='text/javascript'>alert('Invalid QR code for this class attendance.');</script>";

        echo "<script type='text/javascript'>
                    window.location.href = '../studentQRScan.php';
            </script>";
}

?>