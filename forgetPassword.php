<?php
    include("res/website/header.php");
    $tableName = $_GET["tableName"];
?>

<!-- Enter email to send password reset link -->
                <div class="cover_box">
                    <a class="icon-close"><ion-icon name="close-outline"></ion-icon></a>
                    <div class="form-box login">
                        <h2>FORGET PASSWORD</h2>
                        <form action="sendPasswordReset.php" method="post">
                            <div class="input-box">
                                <input type="hidden" name="tableName" value="<?php echo $tableName ?>">
                                <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                                <input type="email" name="email" id="email" required>
                                <label for="email">Email</label>
                            </div>
                            
                            <button onclick="return emailValidate()" type="submit" class="btn" name ="login">SEND</button>
                        </form>
                    </div>
                </div>

 <?php
    include("res/website/footer.php");
?>       

