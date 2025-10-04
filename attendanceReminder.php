<?php
include("DBconnect.php");
session_start();
$currentTime = date("Y-m-d H:i:s");
$expireCheckSql = "select class_attendance_token.classDateID, class_attendance_token.classID, subject.subjectCode, subject.subjectName, class.teacherID, teacher.username, class.session, semester.semester from class_attendance_token 
                    inner join class on class_attendance_token.classID = class.classID
                    inner join subject on class.subjectID = subject.subjectID
                    inner join teacher on class.teacherID = teacher.teacherID
                    inner join semester on class.semesterID = semester.semesterID
                    where checked = 0 and now() > expired_at";
$expireCheckResult = mysqli_query($con, $expireCheckSql);
while($expireCheckData = mysqli_fetch_array($expireCheckResult)){
    $classID = $expireCheckData["classID"];
    $classDateID = $expireCheckData["classDateID"];
    $subjectCode = $expireCheckData["subjectCode"];
    $subjectName = $expireCheckData["subjectName"];
    $teacherID = $expireCheckData["teacherID"];
    $teacherUsername = $expireCheckData["username"];
    $session = $expireCheckData["session"];
    $semester = $expireCheckData["semester"];

    $alertLetter = "";

    // retrieve total duration
    $totalDurationSql = "select duration from class where classID=$classID";
    $totalDurationResult = mysqli_query($con, $totalDurationSql);
    $totaldurationData = $totalDurationResult->fetch_all(MYSQLI_ASSOC);

    // enrolled student ID
    $enrolledStudentIDSql = "select enrollment.studentID, student.email, student.username from enrollment
    inner join student on enrollment.studentID = student.studentID
    where classID=$classID";
    $enrolledStudentIDResult = mysqli_query($con, $enrolledStudentIDSql);
    while($enrolledStudentIDData = mysqli_fetch_array($enrolledStudentIDResult)){
        $studentID = $enrolledStudentIDData["studentID"];
        $email = $enrolledStudentIDData["email"];
        $username = $enrolledStudentIDData["username"];
        // retrieve total absence
        $totalAbsenceSql = "select COUNT(*) as currentAbsence from attendance
            where classDateID in (select class_attendance_token.classDateID from attendance 
            inner join class_attendance_token on attendance.classDateID = class_attendance_token.classDateID
            inner join class on class_attendance_token.classID = class.classID
            where class.classID = $classID) and attendance.studentID = $studentID and status = 'absence'";
        $totalAbsenceResult = mysqli_query($con, $totalAbsenceSql);
        $totalAbsenceData = $totalAbsenceResult->fetch_all(MYSQLI_ASSOC);

        // calculate percentage
        $attendancePrecentage = number_format((((float)$totaldurationData[0]["duration"] - (float)$totalAbsenceData[0]["currentAbsence"]) / (float)$totaldurationData[0]["duration"]) * 100, 2);

        // checking attendance percentage
        if($attendancePrecentage < 80){
            // checking noti email has alreaty send or not
           $checkSendEmailSql = "select sendEmail from enrollment where studentID = $studentID and classID = $classID";
           $checkSendEmailResult = mysqli_query($con, $checkSendEmailSql);
           $checkSendEmailData = $checkSendEmailResult->fetch_all(MYSQLI_ASSOC);

           if($checkSendEmailData[0]["sendEmail"] == 0)
           {

                // send email to student
                $mail = require __DIR__ . "/mailer.php";
                $mail->setFrom("attendara@gmail.com");
                $mail->addAddress($email);
                $mail->Subject = "Attendance Alert: Below 80% Attendance";

                $mail->Body = <<<END

                Hello $username,<br><br>

                We would like to inform you that your current attendance rate for $subjectCode - $subjectName $session (from $semester) is $attendancePrecentage%, which is below the required minimum of 80%.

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
                $updateSendEmailSql = "update enrollment set sendEmail=1 where studentID=$studentID and classID = $classID";
                
                if(mysqli_query($con, $updateSendEmailSql)){
                    $alertLetter .= "";
                }
                else{
                    $alertLetter .= "Fail to send email for student.";
                }

                // sent notification to teacher and admins
                $sendDate = date("Y-m-d H:i:s");

                // to teacher
                $teacherNotification = "Hello $teacherUsername,<br><br>

                We would like to inform you that your student, $username, currently has an attendance rate of $attendancePrecentage% in $subjectCode - $subjectName $session (from $semester), which falls below the required minimum of 80%.

                The student has used all permitted absence days. They are expected to reach out to you to discuss their attendance status and any appropriate next steps.

                Thank you for your attention to this matter.<br><br>

                Best regards,<br>  
                Attendara Team";
                $insertTeacherNotificationSql = "insert into notification(role, role_id, notification, sendDate) values('teacher', $teacherID, '$teacherNotification', '$sendDate')";
                if(mysqli_query($con, $insertTeacherNotificationSql)){
                    $alertLetter .= "";
                }
                else{
                    $alertLetter .= "Fail to send notification for teacher.";
                }

                // to all admin
                $sendAdmin = false;
                $selectAdminSql = "select adminID, username from admin";
                $selectAdminResult = mysqli_query($con, $selectAdminSql);

                while($selectAdminData = mysqli_fetch_array($selectAdminResult)){
                    $adminID = $selectAdminData["adminID"];
                    $adminUsername = $selectAdminData["username"];

                    $adminNotification = "Hello $adminUsername,<br><br>

                    The system would like to inform you that the student, $username, currently has an attendance rate of $attendancePrecentage% in $subjectCode - $subjectName $session (from $semester), which falls below the required minimum of 80%.

                    The student has used all permitted absence days. 

                    Thank you for your attention to this matter.<br><br>

                    Best regards,<br>
                    Attendara – QR Attendance System";

                    $insertAdminNotificationSql = "insert into notification(role, role_id, notification, sendDate) values('admin', $adminID, '$adminNotification', '$sendDate')";
                    if(mysqli_query($con, $insertAdminNotificationSql)){
                        $sendAdmin = true;
                    }
                    else{
                        $sendAdmin = false;
                    }
                }

                if($sendAdmin == true){
                    $alertLetter .= "";
                }
                else{
                    $alertLetter .= "Fail to send notification for admins.";
                }
           }
        }

    }
    $updateCheckExpiredSql = "update class_attendance_token set checked=1 where classDateID=$classDateID";
    
    if(mysqli_query($con, $updateCheckExpiredSql))
    {
        $_SESSION['checkAttendance'] = "true";
        echo json_encode([
            "status" => "success"
        ]);
    }else{
        echo json_encode([
            "status" => "error",
            "message" => $alertLetter ?: "Failed to update checked flag"
        ]);
    }
    

}


?>