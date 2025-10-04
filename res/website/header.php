<?php
    session_start();
    include('DBconnect.php');
    if(!isset($_SESSION['remember']))
    {
        $_SESSION['remember'] = "false";
    }
    if($_SESSION['remember'] == "true")
    {
        switch($_SESSION['activeRole'])
        {
            case 'admin':
                echo "<script type='text/javascript'>
                    window.location.href = 'adminDashboard.php';
                </script>";
                break;
            case 'teacher':
                echo "<script type='text/javascript'>
                    window.location.href = 'teacherDashboard.php';
                </script>";
            break;
            case 'student':
                echo "<script type='text/javascript'>
                    window.location.href = 'studentDashboard.php';
                </script>";
            break;
        }
        
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="res/website/style.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <img class="image-gradient" src="res/images/general/gradient.png" alt="gradient">
    <div class="layer-blur"></div>

    <div class="container">
        <header>
            <div class="header">
                <input type="checkbox" id="check">
                <label for="check" class="check_btn">
                    <i class="fas fa-bars"></i>
                </label>
                <div class="logoContainer">
                    <img src="res/images/qrImages/AttendAraLogo.jpg">
                    <h1 class="logo">AttendAra</h1>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="adminLogin.php">ADMIN</a></li>
                    <li><a href="teacherLogin.php">TEACHER</a></li>
                    <li><a href="studentLogin.php">STUDENT</a></li>
                </ul>
            </nav>

            <!-- <button data-aos="fade-down" data-aos-duration="1500" class="btn-signing">SIGNING</button> -->
        </header>

        <main>
            <div class="content">
