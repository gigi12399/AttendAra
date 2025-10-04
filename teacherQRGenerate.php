<?php
    require "vendor/autoload.php";

    use Endroid\QrCode\QrCode; //QrCode is used to generate QR code data
    use Endroid\QrCode\Writer\PngWriter; //PngWriter is used to render the QR code into an image (PNG format)
    use Endroid\QrCode\Logo\Logo;

    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "teacherQRGenerate";
    $_SESSION["activeTitle"] = "QR";
    include("res/teacher/nav.php");
    
    $classID = "";
    $subject = "";
    $session = "";
    $token = "";
    $uploadFilename = "";
    $uploadImageFile = "";

    if(isset($_POST["generateQR"]) || isset($_POST["uploadQRGenerate"]))
    {
        //access data to insert into the class_attendance_token
        $classID = $_POST["class"];

        $selectSql = "select subject.subjectCode as subject, class.session as session 
                from class 
                inner join subject on class.subjectID = subject.subjectID
                where class.classID = '$classID'";
        $result = mysqli_query($con, $selectSql);
        while($record = mysqli_fetch_array($result)){
            $subject = $record["subject"];
            $session = $record["session"];
        }
        
        date_default_timezone_set("Asia/Yangon");
        $today = date("Y-m-d");

        $token = $classID.$subject.$session.$today;
        $token_hash = hash("sha256", $token);

        $expiry = date("Y-m-d H:i:s", time() + 3600 * 3);

        if(isset($_POST["generateQR"]) && !isset($_POST["uploadQRGenerate"]))
        {
            $checkingQRSql = "select count(*) as isExist from class_attendance_token where classID='$classID' and createdDate='$today'";
            $result = mysqli_query($con, $checkingQRSql);
            $isExist = false;
            while($record = mysqli_fetch_array($result))
            {
                if($record["isExist"] > 0){
                    $isExist = true;
                }
            }

            if(!$isExist)
            {
                // inserting into the class_attendance_token
                $sql = "insert into class_attendance_token(classID, createdDate, token, expired_at) values('$classID', '$today', '$token_hash', '$expiry')";
                
                if(mysqli_query($con, $sql)){
                    $classDateID = mysqli_insert_id($con);

                    // check whether there is enrolled student
                    $enrolledStudentCountSql = "select count(*) as totalEnrolledStudent from enrollment where classID = $classID";
                    $enrolledStudentCountResult = mysqli_query($con, $enrolledStudentCountSql);
                    $enrolledStudentCount = 0;
                    while($enrolledStudentCountRecord = mysqli_fetch_array($enrolledStudentCountResult)){
                        $enrolledStudentCount = $enrolledStudentCountRecord["totalEnrolledStudent"];
                    }

                    if($enrolledStudentCount > 0){
                        //retrieveing all students who enrolled in the that class
                        $sql = "select studentID from enrollment where classID = $classID";
                        $resultStudents = mysqli_query($con, $sql);

                        //query for inserting data into the attendance table
                        $insertAttendanceSql = "insert into attendance(classDateID, studentID) values";
                        $values = [];

                        while ($record = mysqli_fetch_assoc($resultStudents)) {
                            $studentID = $record["studentID"];
                            $values[] = "($classDateID, '$studentID')";
                        }

                        $insertAttendanceSql .= implode(", ", $values);
                        mysqli_query($con, $insertAttendanceSql);
                    }
                }
            }else{
                echo "<script>
                    alert('Your Class has already generated the QR Code for today!!This is your generated QR code...');
                </script>";
            }
        }
    }

    //create QR to show in the page
    $url = "http://localhost/AttendAraQRSystem/studentQRScanManage.php/?token=" . $token . "&classID=" . $classID;

    $qrCode = QrCode::create($url)->setSize(300)->setMargin(10);

    $logo = Logo::create('res/images/qrImages/AttendAraLogo.jpg') 
        ->setResizeToWidth(50);

    $writer = new PngWriter();
    $result = $writer->write($qrCode, $logo);  

    $imageFile = $subject . " " . $session;
    $filename = "res/images/qrImages/".$imageFile.".png";
    file_put_contents($filename, $result->getString());
    
    if(isset($_POST["uploadQRGenerate"]))
    {
        //for printing QR code
        $uploadToken = bin2hex(random_bytes(16));
        $uploadTokenHash = hash("sha256", $uploadToken);

        $uploadSql = "insert into upload_qr_token(uploadToken) values('$uploadTokenHash')";
        mysqli_query($con, $uploadSql);

        $uploadUrl = "http://localhost/AttendAraQRSystem/studentUploadedQRScanManage.php/?token=" . $token . "&classID=" . $classID . "&uploadToken=" . $uploadToken;

        $uploadQrCode = QrCode::create($uploadUrl)->setSize(300)->setMargin(10);

        $logo = Logo::create('res/images/qrImages/AttendAraLogo.jpg') 
            ->setResizeToWidth(50);

        $uploadWriter = new PngWriter();
        $uploadResult = $uploadWriter->write($uploadQrCode, $logo);

        $uploadImageFile = $subject. " " . $session." one-time QR code";
        // Save to file
        $uploadFilename = "res/images/qrImages/".$uploadImageFile.".png";
        file_put_contents($uploadFilename, $uploadResult->getString());
    }
?>
        
    <!-- 
		- #QR code view
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2>QR For Class Attendance</h2>
        </div>
        <div class="scroll-form">
            
            <div class="view-qr-body">
                <div id="printable" class="qrCode">
                    <img src="<?= $filename ?>" alt="QR Code" width="300" height="300">
                </div>
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                    <div class="<?php echo isset($_POST["uploadQRGenerate"]) ? "invisible" : "visible" ?>" id="generateUploadToken">
                        <input type="hidden" name="class" value="<?php echo $classID ?>">
                        <button type="submit" name="uploadQRGenerate" class="generate_btn"><span class='material-symbols-sharp'> qr_code_2 </span> GENERATE ONE-TIME QR</button>
                    </div>
                </form>
                <div class="<?php echo isset($_POST["uploadQRGenerate"]) ? "visible" : "invisible" ?>" id="downloadQR">
                    <a href="<?= $uploadFilename ?>" download="<?= $uploadImageFile ?>">
                        <button class="print_btn"><span class='material-symbols-sharp'> download </span> Download PNG</button>
                    </a>
                </div>
            </div>
            
        </div>
    </section>

<?php
    include('res/teacher/footer.php')
?>