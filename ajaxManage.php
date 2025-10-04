<?php
    include("DBconnect.php");
    /***************************************************************************
     *                    For Admin Site Attendance View                       *
     ***************************************************************************/
    // submit form and get session 
    if(isset($_POST["submitSemesterSubject"])){
        $semesterID = $_POST["semesterID"];
        $subjectID = $_POST["subjectID"];

        $sql = "select class.classID, class.session from class
                inner join subject on class.subjectID = subject.subjectID
                inner join semester on class.semesterID = semester.semesterID
                where class.subjectID = $subjectID and class.semesterID = $semesterID";
        $result = mysqli_query($con, $sql);
        $rv = "";

        if($result)
        {
            $rv = $result->fetch_all(MYSQLI_ASSOC);
        }
        
            echo json_encode($rv);
    }

    //get attendance by clicking session
    if(isset($_POST["classID"]))
    {
        $classID = $_POST["classID"];
        $data = [];

        $subjectSql = "
        select subject.subjectCode, subject.subjectName, class.duration FROM class
        inner join subject on class.subjectID = subject.subjectID
        where class.classID = $classID;
        ";
        $subjectResult = mysqli_query($con, $subjectSql);
        if($subjectResult)
        {
            $data = $subjectResult->fetch_assoc();
        }

        $totalClassSql = "
        SELECT COUNT(classDateID) as totalClassAttendance FROM class
        inner join class_attendance_token as catoken on class.classID = catoken.classID
        where class.classID = $classID;
        ";
        $totalClassResult = mysqli_query($con, $totalClassSql);
        if($totalClassResult)
        {
            $data += $totalClassResult->fetch_assoc();
        }
        echo json_encode($data);
    }

    if(isset($_POST["classIDforCreatedDate"]))
    {
        $classID = $_POST["classIDforCreatedDate"];
        $createdDateData = [];

        $createdDateSql = "
        SELECT class.classID, createdDate FROM class_attendance_token
        inner join class on class.classID = class_attendance_token.classID
        where class.classID = $classID
        order by createdDate desc";
        $createdDateResult = mysqli_query($con, $createdDateSql);
        if($createdDateResult)
        {
            $createdDateData = $createdDateResult->fetch_all(MYSQLI_ASSOC);
        }
        echo json_encode($createdDateData);
    }

    if(isset($_POST["classIDforStudentAttendance"]))
    {
        $classID = $_POST["classIDforStudentAttendance"];
        $attendanceData = [];

        $totalRunningClassSql = "select COUNT(classDateID) as totalRunningClass from class
        inner join class_attendance_token as catoken on class.classID = catoken.classID
        where class.classID = $classID";
        $runningClassResult = mysqli_query($con, $totalRunningClassSql);
        $runningClassData = $runningClassResult->fetch_all(MYSQLI_ASSOC);

        $totalProjectedClassSql = "select duration as totalProjectedClass from class where classID=$classID";
        $totalProjectedClassResult = mysqli_query($con, $totalProjectedClassSql);
        $totalProjectedClassData = $totalProjectedClassResult->fetch_all(MYSQLI_ASSOC);

        $studentSql = "select student.studentID, student.profile, student.username, attendance.registered_at, attendance.status, attendance.classDateID from attendance
        inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
        inner join student on attendance.studentID = student.studentID
        where attendance.classDateID = (SELECT classDateID FROM class_attendance_token WHERE classID = $classID order by createdDate desc limit 1)";
        $studentResults = mysqli_query($con, $studentSql);
        while($studentResult = mysqli_fetch_assoc($studentResults))
        {
            $studentID = $studentResult["studentID"];
            $currentPresentSql = "select COUNT(*) as currentPresent from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $classID) and studentID = $studentID and status = 'present'";
            $currentPresentResult = mysqli_query($con, $currentPresentSql);
            $currentPresentData = $currentPresentResult->fetch_all(MYSQLI_ASSOC);

            $totalAbsenceSql = "select COUNT(*) as totalAbsence from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $classID) and studentID = $studentID and status = 'absence'";
            $totalAbsenceResult = mysqli_query($con, $totalAbsenceSql);
            $totalAbsenceData = $totalAbsenceResult->fetch_all(MYSQLI_ASSOC);


            $finalRow = array_merge($studentResult, $runningClassData[0], $totalProjectedClassData[0], $currentPresentData[0], $totalAbsenceData[0]);
            $attendanceData[] = $finalRow;
        }
        echo json_encode($attendanceData);
    }

    //to select attendance according to the createdDate
    if(isset($_POST["classIDSearchbyCreatedDate"]) && isset($_POST["createdDate"]))
    {
        $classID = $_POST["classIDSearchbyCreatedDate"];
        $createdDate = $_POST["createdDate"];
        $selectedAttendanceData = [];

        $totalRunningClassSql = "select COUNT(classDateID) as totalRunningClass from class
        inner join class_attendance_token as catoken on class.classID = catoken.classID
        where class.classID = $classID";
        $runningClassResult = mysqli_query($con, $totalRunningClassSql);
        $runningClassData = $runningClassResult->fetch_all(MYSQLI_ASSOC);

        $totalProjectedClassSql = "select duration as totalProjectedClass from class where classID=$classID";
        $totalProjectedClassResult = mysqli_query($con, $totalProjectedClassSql);
        $totalProjectedClassData = $totalProjectedClassResult->fetch_all(MYSQLI_ASSOC);

        $studentSql = "select student.studentID, student.profile, student.username, attendance.registered_at, attendance.status, attendance.classDateID from attendance
        inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
        inner join student on attendance.studentID = student.studentID
        where attendance.classDateID = (SELECT classDateID FROM class_attendance_token WHERE classID = $classID and createdDate= '$createdDate')";
        $studentResults = mysqli_query($con, $studentSql);
        while($studentResult = mysqli_fetch_assoc($studentResults))
        {
            $studentID = $studentResult["studentID"];
            $currentPresentSql = "select COUNT(*) as currentPresent from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $classID) and studentID = $studentID and status = 'present'";
            $currentPresentResult = mysqli_query($con, $currentPresentSql);
            $currentPresentData = $currentPresentResult->fetch_all(MYSQLI_ASSOC);

            $totalAbsenceSql = "select COUNT(*) as totalAbsence from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $classID) and studentID = $studentID and status = 'absence'";
            $totalAbsenceResult = mysqli_query($con, $totalAbsenceSql);
            $totalAbsenceData = $totalAbsenceResult->fetch_all(MYSQLI_ASSOC);


            $finalRow = array_merge($studentResult, $runningClassData[0], $totalProjectedClassData[0], $currentPresentData[0], $totalAbsenceData[0]);
            $selectedAttendanceData[] = $finalRow;
        }
        echo json_encode($selectedAttendanceData);
    }


    //update attendance status and select back to show data
    if(isset($_POST["studentID"]) && isset($_POST["classDateID"]) && isset($_POST["status"])){
        $updatedStudentID = $_POST["studentID"];
        $classDateID = $_POST["classDateID"];
        $status = $_POST["status"];


        // update student attendance while clicking the respective buttons
        if($status == "present"){
            $registered_at = date("Y-m-d H:i:s");
            $updateSql = "update attendance set registered_at = '$registered_at', status = '$status' where studentID = $updatedStudentID and classDateID = $classDateID";
        }else{
            $updateSql = "update attendance set registered_at = '0000-00-00 00:00:00', status = '$status' where studentID = $updatedStudentID and classDateID = $classDateID";
        }

        if(mysqli_query($con, $updateSql)){
            // to check attendance percentage and send email and notifications
            $updatedStudentClassDurationSql = "select class.duration, class.classID from attendance
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where attendance.classDateID = $classDateID and attendance.studentID = $updatedStudentID";
            $updatedStudentClassDurationResult = mysqli_query($con, $updatedStudentClassDurationSql);
            $updatedStudentClassDurationData = $updatedStudentClassDurationResult->fetch_all(MYSQLI_ASSOC);
            
            $updatedStudentClassID = $updatedStudentClassDurationData[0]["classID"];
            // fetch necessary data
            $updatedStudentInfoSql = "select subject.subjectCode, subject.subjectName, student.username as studentName, student.email, teacher.teacherID, teacher.username as teacherName, class.session, semester.semester from enrollment
                                    inner join class on enrollment.classID = class.classID
                                    inner join student on enrollment.studentID = student.studentID
                                    inner join subject on class.subjectID = subject.subjectID
                                    inner join teacher on class.teacherID = teacher.teacherID
                                    inner join semester on class.semesterID = semester.semesterID
                                    where enrollment.classID = $updatedStudentClassID and enrollment.studentID = $updatedStudentID";
            $updatedStudentInfoResult = mysqli_query($con, $updatedStudentInfoSql);
            $updatedStudentInfoData = $updatedStudentInfoResult->fetch_all(MYSQLI_ASSOC);
            // data
            $updatedStudentsubjectCode = $updatedStudentInfoData[0]["subjectCode"];
            $updatedStudentsubjectName = $updatedStudentInfoData[0]["subjectName"];
            $updatedStudentName = $updatedStudentInfoData[0]["studentName"];
            $updatedStudentEmail = $updatedStudentInfoData[0]["email"];
            $updatedStudentTeacherID = $updatedStudentInfoData[0]["teacherID"];
            $updatedStudentTeacherName = $updatedStudentInfoData[0]["teacherName"];
            $updatedStudentSession = $updatedStudentInfoData[0]["session"];
            $updatedStudentSemester = $updatedStudentInfoData[0]["semester"];
            

            $updatedStudentTotalAbsenceSql = "select COUNT(*) as currentAbsence from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $updatedStudentClassID) and studentID = $updatedStudentID and status = 'absence'";
            $updatedStudentTotalAbsenceResult = mysqli_query($con, $updatedStudentTotalAbsenceSql);
            $updatedStudentTotalAbsenceData = $updatedStudentTotalAbsenceResult->fetch_all(MYSQLI_ASSOC);
            
            // calculate percentage
            $attendancePrecentage = number_format((((float)$updatedStudentClassDurationData[0]["duration"] - (float)$updatedStudentTotalAbsenceData[0]["currentAbsence"]) / (float)$updatedStudentClassDurationData[0]["duration"]) * 100, 2);
            
            // checking noti email has alreaty send or not
            $checkSendEmailSql = "select sendEmail from enrollment where studentID = $updatedStudentID and classID = $updatedStudentClassID";
            $checkSendEmailResult = mysqli_query($con, $checkSendEmailSql);
            $checkSendEmailData = $checkSendEmailResult->fetch_all(MYSQLI_ASSOC);
            // checking attendance percentage
            if($attendancePrecentage < 80){
                if((int)$checkSendEmailData[0]["sendEmail"] === 0)
                {
                    // send email to student
                    $mail = require __DIR__ . "/mailer.php";
                    $mail->setFrom("attendara@gmail.com");
                    $mail->addAddress($updatedStudentEmail);
                    $mail->Subject = "Attendance Alert: Below 80% Attendance";

                    $mail->Body = <<<END

                    Hello $updatedStudentName,<br><br>

                    We would like to inform you that your current attendance rate for $updatedStudentsubjectCode - $updatedStudentsubjectName is $attendancePrecentage% $updatedStudentSession (from $updatedStudentSemester), which is below the required minimum of 80%.

                    You have used all your allowed absences. Please contact the Student Services or your course instructor as soon as possible to discuss your attendance status and any necessary actions.

                    Thank you for your attention to this matter.<br><br>

                    Best regards,<br>
                    Attendara Team

                    END;

                    try{
                        $mail->send();
                    }catch(Exception $e)
                    {
                        echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
                    }

                    // updated that the email has already sent
                    $updateSendEmailSql = "update enrollment set sendEmail=1 where studentID=$updatedStudentID and classID = $updatedStudentClassID";
                    mysqli_query($con, $updateSendEmailSql);

                    // sent notification to teacher and admins
                    $sendDate = date("Y-m-d H:i:s");

                    // to teacher
                    $teacherNotification = "Hello $updatedStudentTeacherName,<br><br>

                    We would like to inform you that your student, $updatedStudentName, currently has an attendance rate of $attendancePrecentage% in $updatedStudentsubjectCode - $updatedStudentsubjectName $updatedStudentSession (from $updatedStudentSemester), which falls below the required minimum of 80%.

                    The student has used all permitted absence days. They are expected to reach out to you to discuss their attendance status and any appropriate next steps.

                    Thank you for your attention to this matter.<br><br>

                    Best regards,<br>  
                    Attendara Team";
                    $insertTeacherNotificationSql = "insert into notification(role, role_id, notification, sendDate) values('teacher', $updatedStudentTeacherID, '$teacherNotification', '$sendDate')";
                    mysqli_query($con, $insertTeacherNotificationSql);

                    // to all admin
                    $sendAdmin = false;
                    $selectAdminSql = "select adminID, username from admin";
                    $selectAdminResult = mysqli_query($con, $selectAdminSql);

                    while($selectAdminData = mysqli_fetch_array($selectAdminResult)){
                        $adminID = $selectAdminData["adminID"];
                        $adminUsername = $selectAdminData["username"];

                        $adminNotification = "Hello $adminUsername,<br><br>

                        The system would like to inform you that the student, $updatedStudentName, currently has an attendance rate of $attendancePrecentage% in $updatedStudentsubjectCode - $updatedStudentsubjectName $updatedStudentSession (from $updatedStudentSemester), which falls below the required minimum of 80%.

                        The student has used all permitted absence days. 

                        Thank you for your attention to this matter.<br><br>

                        Best regards,<br>
                        Attendara – QR Attendance System";

                        $insertAdminNotificationSql = "insert into notification(role, role_id, notification, sendDate) values('admin', $adminID, '$adminNotification', '$sendDate')";
                        mysqli_query($con, $insertAdminNotificationSql);
                    }
                }
            }
            
            // retrieving attendance to show in the attendance table
            $updatedAttendanceData = [];
            $afterUpdatedStudentSql = "select student.studentID, student.profile, student.username, attendance.registered_at, attendance.status, attendance.classDateID, class_attendance_token.classID from attendance
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join student on attendance.studentID = student.studentID
            where attendance.classDateID = $classDateID";
            $studentResults = mysqli_query($con, $afterUpdatedStudentSql);
            while($studentResult = mysqli_fetch_assoc($studentResults))
            {
                $classID = $studentResult["classID"];
                
                $totalRunningClassSql = "select COUNT(classDateID) as totalRunningClass from class
                inner join class_attendance_token as catoken on class.classID = catoken.classID
                where class.classID = $classID";
                $runningClassResult = mysqli_query($con, $totalRunningClassSql);
                $runningClassData = $runningClassResult->fetch_all(MYSQLI_ASSOC);

                $totalProjectedClassSql = "select duration as totalProjectedClass from class where classID=$classID";
                $totalProjectedClassResult = mysqli_query($con, $totalProjectedClassSql);
                $totalProjectedClassData = $totalProjectedClassResult->fetch_all(MYSQLI_ASSOC);
                
                $studentID = $studentResult["studentID"];
                $currentPresentSql = "select COUNT(*) as currentPresent from attendance
                where classDateID in (select class_attendance_token.classDateID from attendance 
                inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
                inner join class on class_attendance_token.classID = class.classID
                where class.classID = $classID) and studentID = $studentID and status = 'present'";
                $currentPresentResult = mysqli_query($con, $currentPresentSql);
                $currentPresentData = $currentPresentResult->fetch_all(MYSQLI_ASSOC);

                $totalAbsenceSql = "select COUNT(*) as totalAbsence from attendance
                where classDateID in (select class_attendance_token.classDateID from attendance 
                inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
                inner join class on class_attendance_token.classID = class.classID
                where class.classID = $classID) and studentID = $studentID and status = 'absence'";
                $totalAbsenceResult = mysqli_query($con, $totalAbsenceSql);
                $totalAbsenceData = $totalAbsenceResult->fetch_all(MYSQLI_ASSOC);

                $finalRow = array_merge($studentResult, $runningClassData[0], $totalProjectedClassData[0], $currentPresentData[0], $totalAbsenceData[0]);
                $updatedAttendanceData[] = $finalRow;
            }
            echo json_encode($updatedAttendanceData);
        }
    }


    /***************************************************************************
     *                    For Teacher Site Attendance View                       *
     ***************************************************************************/
    // submit form and get session 
    if(isset($_POST["submitSemesterSubjectInTeacher"])){
        $semesterID = $_POST["semesterID"];
        $subjectID = $_POST["subjectID"];
        $teacherID = $_POST["teacherID"];

        $sql = "select class.classID, class.session from class
                inner join subject on class.subjectID = subject.subjectID
                inner join semester on class.semesterID = semester.semesterID
                inner join teacher on class.teacherID = teacher.teacherID
                where class.subjectID = $subjectID and class.semesterID = $semesterID and class.teacherID = $teacherID";
        $result = mysqli_query($con, $sql);
        $rv = "";

        if($result)
        {
            $rv = $result->fetch_all(MYSQLI_ASSOC);
        }
        
            echo json_encode($rv);
    }


    /***************************************************************************
     *                    For Student Site Attendance View                       *
     ***************************************************************************/
    // submit form and get session 
    if(isset($_POST["semesterID"]) && isset($_POST["studentID"])){
        $semesterID = $_POST["semesterID"];
        $studentID = $_POST["studentID"];

        $sql = "select class.classID, subject.subjectCode from class
                inner join subject on class.subjectID = subject.subjectID
                inner join semester on class.semesterID = semester.semesterID
                where class.semesterID = $semesterID and class.classID in (select distinct classID from enrollment where studentID = $studentID)";
        $result = mysqli_query($con, $sql);
        $rv = [];

        while($record = mysqli_fetch_assoc($result)){
            $row = $record;
            $student = ["studentID" => "$studentID"];
            $rv[] = array_merge($row, $student);
        }

        echo json_encode($rv);
    }

    if(isset($_POST["classIDForCalculationData"]) && isset($_POST["studentIDForCalculationData"])){
        $classID = $_POST["classIDForCalculationData"];
        $studentID = $_POST["studentIDForCalculationData"];

        $totalRunningClassSql = "select COUNT(classDateID) as totalRunningClass from class
        inner join class_attendance_token as catoken on class.classID = catoken.classID
        where class.classID = $classID";
        $runningClassResult = mysqli_query($con, $totalRunningClassSql);
        $runningClassData = $runningClassResult->fetch_all(MYSQLI_ASSOC);

        $totalProjectedClassSql = "select duration as totalProjectedClass from class where classID=$classID";
        $totalProjectedClassResult = mysqli_query($con, $totalProjectedClassSql);
        $totalProjectedClassData = $totalProjectedClassResult->fetch_all(MYSQLI_ASSOC);

        $currentPresentSql = "select COUNT(*) as currentPresent from attendance
        where classDateID in (select class_attendance_token.classDateID from class_attendance_token
        inner join class on class_attendance_token.classID = class.classID
        where class.classID = $classID) and studentID = $studentID and status = 'present'";
        $currentPresentResult = mysqli_query($con, $currentPresentSql);
        $currentPresentData = $currentPresentResult->fetch_all(MYSQLI_ASSOC);

        $totalAbsenceSql = "select COUNT(*) as totalAbsence from attendance
        where classDateID in (select class_attendance_token.classDateID from class_attendance_token
        inner join class on class_attendance_token.classID = class.classID
        where class.classID = $classID) and studentID = $studentID and status = 'absence'";
        $totalAbsenceResult = mysqli_query($con, $totalAbsenceSql);
        $totalAbsenceData = $totalAbsenceResult->fetch_all(MYSQLI_ASSOC);

        $finalRow = array_merge($runningClassData[0], $totalProjectedClassData[0], $currentPresentData[0], $totalAbsenceData[0]);
        $studentAttendanceAllData[] = $finalRow;

        echo json_encode($studentAttendanceAllData);

    }

    if(isset($_POST["classIDForAttendanceData"]) && isset($_POST["studentIDForAttendanceData"])){
        $classID = $_POST["classIDForAttendanceData"];
        $studentID = $_POST["studentIDForAttendanceData"];
        $studentAttendanceData = [];

        $studentAttendanceSql = "select class.classID, subject.subjectCode, subject.subjectName, class.session, class_attendance_token.createdDate, attendance.registered_at, attendance.status from attendance
        inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
        inner join class on class_attendance_token.classID = class.classID
        inner join subject on class.subjectID = subject.subjectID
        where attendance.classDateID in (select classDateID from class_attendance_token where classID = $classID) and studentID = $studentID";
        $studentAttendanceResult = mysqli_query($con, $studentAttendanceSql);
        if($studentAttendanceResult){
            $studentAttendanceData = $studentAttendanceResult->fetch_all(MYSQLI_ASSOC);
        }
        echo json_encode($studentAttendanceData);

    }


    
    /***************************************************************************
     *                   Notification For Admin and Teacher                    *
     ***************************************************************************/
    if(isset($_POST["noti_role"]) && isset($_POST["noti_role_id"])){
        $noti_role = $_POST["noti_role"];
        $noti_role_id = $_POST["noti_role_id"];

        $selectNotiCountSql = "select count(*) as totalNoti from notification
                                where role = '$noti_role' and role_id = $noti_role_id and seen = 0";
        $selectNotiCountResult = mysqli_query($con, $selectNotiCountSql);
        $selectNotiCountData = $selectNotiCountResult->fetch_all(MYSQLI_ASSOC);

        echo json_encode($selectNotiCountData);
    }

    
        
?>