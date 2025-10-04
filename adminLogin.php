<?php
    include("res/website/header.php");
?>
                <div class="cover_box">
                    <a href="index.php" class="icon-close"><ion-icon name="close-outline"></ion-icon></a>
                    <div class="form-box login">
                        <h2>ADMIN LOGIN</h2>
                        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                            <div class="input-box">
                                <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                                <input type="email" name="email" id="email" required>
                                <label for="email">Email</label>
                            </div>
                            <div class="input-box">
                                <span class="icon"><ion-icon name="eye-outline" id="eyeicon"></ion-icon></span>
                                <input type="password" name="password" id="password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="remember-forgot">
                                <label ><input type="checkbox" name="remember" value="remember">Remember me</label>
                                <a href="forgetPassword.php?tableName=admin">Forgot password?</a>
                            </div>
                            <button onclick="return loginValidate()" type="submit" class="btn" name ="login">LOGIN</button>
                        </form>
                    </div>
                </div>

 <?php
    include("res/website/footer.php");
?>       

<?php
    if(isset($_POST['login']))
    {
        //access email and password
        $email = $_POST['email'];
        $password = $_POST['password'];

        //select query
        $sql = "select * from admin where email = '$email'";
        $result = mysqli_query($con, $sql);
        $isExist = false;

        while($record = mysqli_fetch_array($result))
        {
            if(password_verify($_POST["password"], $record["password"]))
            {
                if($_POST['remember'])
                {
                    $_SESSION['remember'] = "true";
                    $_SESSION['activeName'] = $record['username'];
                    $_SESSION['activeID'] = $record['adminID'];
                    $_SESSION['isMain'] = $record['isMain'];
                    $_SESSION['profile'] = $record['profile'];
                    $_SESSION['activeRole'] = "admin";
                    $_SESSION['checkAttendance'] = false;
                }
                else{
                    $_SESSION['remember'] = "false";
                    $_SESSION['activeName'] = $record['username'];
                    $_SESSION['isMain'] = $record['isMain'];
                    $_SESSION['activeID'] = $record['adminID'];
                    $_SESSION['profile'] = $record['profile'];
                    $_SESSION['activeRole'] = "admin";
                    $_SESSION['checkAttendance'] = false;
                }
                $isExist = true;
            }
            
        }

        if($isExist)
        {
            echo "<script type='text/javascript'>alert('Login Successful!!');</script>";
            echo "<script type='text/javascript'>
                    window.location.href = 'adminDashboard.php';
                </script>";
        }else{
            echo "<script>alert('Login Unsuccessful. Please Try Again!');</script>";
        }
    }
?>