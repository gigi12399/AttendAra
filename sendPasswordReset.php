<?php
session_start();
include("DBconnect.php");
$email = $_POST["email"];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$tableName = $_POST["tableName"];

$sql = "UPDATE $tableName 
SET reset_token_hash = '$token_hash', 
reset_token_expires_at = '$expiry' 
WHERE email = '$email'";

if(mysqli_query($con, $sql))
{
    $mail = require __DIR__ . "/mailer.php";
    $mail->setFrom("attendara@gmail.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";
    $mail->Body = <<<END
    
    Click <a href="http://localhost/AttendAraQRSystem/resetPassword.php?token=$token&tableName=$tableName">here</a> to reset your password.

    END;

    try{
        $mail->send();
    }catch(Exception $e)
    {
        echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
    }
    
    echo "Message has been sent. Please check your inbox";
}
echo "<script type='text/javascript'>alert('Message has been sent. Please check you inbox.');</script>";

echo "<script type='text/javascript'>
        window.location.href = 'index.php';
    </script>";





?>