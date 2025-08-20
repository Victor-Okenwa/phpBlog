<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./images/PERISTERALOGO2.jpg" type="image/x-icon">

    <title>Peristera Technologies</title>
    <link rel="stylesheet" href="css/all.css">

    <link rel="stylesheet" href="./css/boot4.css">

    <link rel="stylesheet" href="css/reg.css">
</head>

<body>
    <div class="wrapper">
        <section class="form signup">
            <form action="#" id="form_sign">

                <div class="error-txt"></div>

                <div class="success-txt bg-success p-2 text-light text-center rounded-sm" style="display: none;"></div>

                <div class="name-details">
                    <div class="field input">
                        <label>First Name</label>
                        <input type="text" name="fname" placeholder="First Name" class="form-control" required>
                    </div>
                    <div class="field input">
                        <label>Surname</label>
                        <input type="text" name="lname" class="form-control" placeholder="Surname" required>
                    </div>
                </div>
                <div class="field input">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="field input">
                    <label>Password</label>
                    <input type="password" autocapitalize="off" autocomplete="off" minlength="6" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                    <i class="fas fa-eye"></i>
                </div>
                <div class="field input">
                    <label>Confirm Password</label>
                    <input type="password" autocapitalize="off" autocomplete="off" minlength="6" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                </div>
                <div class="field">
                    <span class="input-grp"> <input type="checkbox" name="remember" class="checker" id=""> &nbsp; &nbsp; &nbsp;
                        &nbsp;&nbsp;&nbsp; Remember Me</span>
                </div>
                <div class="field button">
                    <input type="submit" name="registerBtn" id="register" value="Sign Up">
                    <img src="./gifs/4 Fading blocks (1).gif" class="img-fluid" id="loader" style="display: none; height: 40px; width:70px" alt="">
                </div>
            </form>
            <div class="link">Already signed up? <a href="login.php">Login Now</a></div>
            <div class="link">Already signed up? <a href="index.php">Back to home page</a></div>
        </section>
    </div>

    <script src="./js/jquery3.6.0.js"></script>
    <script src="./js/bootstrap4.js"></script>
    <script src="./js/hideShow.js"></script>
    <script src="./js/reg.js"></script>
    <script>
        $(document).ready(function() {
            $('#register').click(function() {
                $.ajax({
                    type: 'POST',
                    url: 'reg.php',
                    data: {
                        form: $('#form_sign').val()
                    },
                    beforeSend: function() {
                        $('#loader').show();
                    },
                    success: function(data) {
                        $('#register').html(data);
                        $('#loader').hide();
                        $('#register').show();
                    },
                });
            });
        });
    </script>
</body>

</html>