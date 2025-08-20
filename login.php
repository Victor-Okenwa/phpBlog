<?php

// session_start();
// include "php/config.php";

// if(isset($_SESSION['admin_id']) || isset($_COOKIE['ad_id'])){
//     header("Location: ./admin/index.php");
// }

// echo  time() +   8035200;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./images/PERISTERALOGO2.jpg" type="image/x-icon">

    <title>Realtime Chat App | Dopeman designs</title>
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="./css/boot4.css">
    <link rel="stylesheet" href="css/reg.css">
</head>

<body>
    <div class="wrapper">
        <section class="form signup">
            <form action="#" id="form_sign">
                <div class="error-txt" class="px-2 bg-warning text-light"></div>
                <div class="field input">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" 
                     value="<?php if(isset($_COOKIE["Email"])) { echo $_COOKIE["Email"]; } ?>" required>
                </div>
                <div class="field input">
                    <label>Password</label>
                    <input autocapitalize="off" type="password" minlength="6" 
                    name="password" placeholder="Enter your password" 
                    value="<?php if(isset($_COOKIE["Password"])) { echo $_COOKIE["Password"]; } ?>" 
                    required>
                    <i class="fas fa-eye"></i>
                </div>
                <div class="field">
                    <span class="input-grp"> <input type="checkbox" name="rememberMe" class="checker" <?php echo isset($_COOKIE['Email']) && isset($_COOKIE['Password'])  > 0 ? "checked" : ""  ?>> &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp; Remember Me</span>
                </div>
                <div class="field button">
                    <input type="submit" value="SignIn" name="login" id="login">
                    <img src="./gifs/4 Fading blocks.gif" id="loader" style="height: 30px; width: 30px; display: none" alt="">
                </div>
            </form>
            <div class="link">Dont have an account? <a href="signup.php">Signup Now</a></div>
            <div class="link">Forgotten Password? <a href="signup.php">Forgot password</a></div>
            <div class="link">Already signed up? <a href="index.php">Back to home page</a></div>
        </section>
    </div>

    <script src="./js/jquery3.6.0.js"></script>
    <script src="./js/bootstrap4.js"></script>
    <script src="./js/hideShow.js"></script>
    <script src="./js/login.js"></script>

    <script>
                $(document).ready(function(){
            $('#login').click(function(){
                $.ajax({
                    type: 'POST',
                    url: 'login_action.php',
                    data:{
                        form: $('#form_sign').val(),
                },
                beforeSend:function(){
                    $('#loader').show();
                },
                success:function(data){
                    // $('#txt').html(data);
                    $('#login').html(data);
                    $('#loader').hide();
                    $('#login').show();
                },
            });
            });
        });
    </script>
</body>

</html>