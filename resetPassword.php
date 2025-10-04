<?php
include("DBconnect.php");

//after submit form to update password
if(isset($_POST["reset"])) 
{
    $resetToken = $_POST["token"];
    $resetTable = $_POST["tableName"];

    $token_hash = hash("sha256", $resetToken);

    $sql = "SELECT * FROM $resetTable WHERE reset_token_hash = '$token_hash'";

    $result = mysqli_query($con, $sql);

    $user = $result->fetch_assoc();

    if($user === null){
        die("token not found");
    }

    if(strtotime($user["reset_token_expires_at"]) <= time()){
        die("token has expired");
    }

    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $roleID = $resetTable . "ID";
    $id = $user["$roleID"];

    $sql = "UPDATE $resetTable
            SET password = '$password_hash',
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
            WHERE $roleID = $id";

    mysqli_query($con, $sql);

    $loginDirection = $resetTable . "Login.php";

    echo "<script type='text/javascript'>alert('password updated. You can now login.');</script>";

    echo "<script type='text/javascript'>
            window.location.href = '$loginDirection';
        </script>";
}else{
    // come from the email link
    $token = $_GET["token"];
    $tableName = $_GET["tableName"];

    $token_hash = hash("sha256", $token);

    $sql = "SELECT * FROM $tableName WHERE reset_token_hash = '$token_hash'";

    $result = mysqli_query($con, $sql);

    $user = $result->fetch_assoc();

    if($user === null){
        die("token not found");
    }

    if(strtotime($user["reset_token_expires_at"]) <= time()){
        die("token has expired");
    }
}




?>

<?php
    include("res/website/header.php");
?>
                <div class="cover_box">
                    <a class="icon-close"><ion-icon name="close-outline"></ion-icon></a>
                    <div class="form-box login">
                        <h2>RESET PASSWORD</h2>
                        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="post">
                            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                            <input type="hidden" name="tableName" value="<?php echo $tableName ?>">
                            <div class="input-box">
                                <span class="icon"><ion-icon name="eye-outline" id="eyeicon"></ion-icon></span>
                                <input type="password" name="password" id="password" required>
                                <label for="password">Password</label>
                                <span id='pwd-length'></span>
                            </div>
                            <div class="input-box" style="margin-top: 3rem;">
                                <span class="icon"><ion-icon name="eye-outline" id="confirm-eyeicon"></ion-icon></span>
                                <input type="password" name="password" id="confirm-password" required>
                                <label for="password">Confirm Password</label>
                                <span id='pwd-error'></span>
                            </div>
                            
                            <button onclick="return passwordValidate()" type="submit" class="btn" name ="reset">SEND</button>
                        </form>
                    </div>
                </div>

<?php
    include("res/website/footer.php");
?>   

