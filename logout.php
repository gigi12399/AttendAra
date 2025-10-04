<?php 
	session_start();
	session_destroy();
	unset($_SESSION['activeLink']);//delete session
	unset($_SESSION['activeName']);//delete session
	unset($_SESSION['activeID']);//delete session
	unset($_SESSION['activeRole']);//delete session

    session_start();
    $_SESSION['remember'] = "false";
	$_SESSION['checkAttendance'] = "false";
	header('location:index.php');
 ?>