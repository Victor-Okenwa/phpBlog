
<?php

session_start();
include_once "php/config.php";

 if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
}

if(isset($_POST['submit'])){
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    if($password !== ""){
        if($password == $cpassword){
            $sql_seek = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
            $data = mysqli_fetch_assoc($sql_seek);

            $hash = password_hash($password, PASSWORD_BCRYPT);

            $sql_update = mysqli_query($conn, "UPDATE admintable SET 
            password = '{$hash}'
             WHERE admin_id = {$_SESSION['admin_id']}");

             if($sql_update){
                 $_SESSION['success'] = " Password Update was successful";
                 header("Location: index.php");
             }
        }else{
        $_SESSION['text'] = "<h3 class='bg-danger'>Check password</h3>";
        }
    }else{
        echo $_SESSION['text'] = "<h3 class='bg-danger'>Password is required</h3>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Forgot Password</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

<?php  if(isset($_SESSION['text']) && $_SESSION['text'] !== ""){echo $_SESSION['text'];} ?>

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-password-image">
                                <img src="../images/profile.png" class="img-fluid w-100 h-100" alt="">
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-2">Forgot Your Password?</h1>
                                        <p class="mb-4">We get it, stuff happens. Just enter your email address below
                                            and we'll send you a link to reset your password!</p>
                                    </div>
                                    <form class="user" action="" method="POST">
                                        <label>New Password</label>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="password_Input" name="password"
                                                placeholder="Enter new password"  minlength="6" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Confirm Password</label>
                                            <input type="password" class="form-control form-control-user"
                                                id="cpassword" aria-describedby="emailHelp"
                                                placeholder="Enter new password" name="confirmPassword" minlength="6" required>
                                        </div>
                                        <div class="form-group w-100">
                                            <button type="submit" class="btn btn-primary rounded-sm w-100" id="change" name="submit">Submit</button>
                                            <img src="./gifs/4 Fading blocks (1).gif" id="loader" style="display: none;" width="50" height="50" alt="">
                                        </div>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="index.php"><i class="fas fa-arrow-left"></i> Back to home</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <!-- <script src="./js/jquery3.4.1.min.js"></script> -->

    <script>
    $(document).ready(function(){
       $("#password_input").focus();
    //     $("#change").keypress(function(){
    //         $.ajax({
    //             type: 'POST',
    //             url: '',
    //             data:{
    //                 name:  $("#passeord_input").val(),
    //             },
    //             beforeSend: function(){
    //                 $('#loader').show();
    //                 $("#change").hide();
    //             },
    //             success:function(data){
    //                 $("#output").html(data);
    //                 $('#loader').hide();
    //             }
    //         });
    //     //     if(password !=""){

    //     // }else{
    //     //     alert("Password canot be left empty")
    //     // }
    //     });
    });
    </script>

</body>

</html>