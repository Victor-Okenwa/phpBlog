<?php
session_start();
include_once "php/config.php";
$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$hashed_pwd = password_hash($password, PASSWORD_DEFAULT);

$cpassword = mysqli_real_escape_string($conn, $_POST['confirm_password']);


      if(!empty($fname)&& !empty($lname)&& !empty($email)&& !empty($password) && !empty($cpassword) ){

        // lets check if user email is valid or not
        if(filter_var($email, FILTER_VALIDATE_EMAIL)){ //IF email is valid
            // lets check if email already exists in the database
            $sql = mysqli_query($conn, "SELECT Email FROM admintable WHERE Email = '{$email}'");
            $sql_reg = mysqli_query($conn, "SELECT Email FROM register WHERE Email = '{$email}'");
        if($password === $cpassword){
            if(mysqli_num_rows($sql) > 0 || mysqli_num_rows($sql_reg) > 0){
                echo("$email - Already exists, please choose another email");
            }else{
                if( strlen($password)>= 6 ){
                     // lets insert all user data into the table
                     $random_id = rand(time(), 1000000000);
                     $status = "Active now";
                     $sql2 = mysqli_query($conn, "INSERT INTO register (unique_id, FirstName, LastName, Email, Password, img, status)
                                         VALUES ({$random_id}, '{$fname}', '{$lname}', '{$email}', '{$hashed_pwd}', '0', '{$status}')");
                     if($sql2){
                         $sql3 = mysqli_query($conn, "SELECT * FROM register WHERE Email = '{$email}'");
                         if(mysqli_num_rows($sql3) > 0){
                             $row = mysqli_fetch_assoc($sql3);
                             $_SESSION['id'] = $row['id'];
                             $_SESSION['unique_id'] = $row['unique_id'];
                             $_SESSION['img'] = $row['img'];
                             $_SESSION['status'] = $row['status'];
                             $_SESSION['email'] = $row['Email'];
                             $_SESSION['sucess_user'] = "New user $fname $lname was sigined up ";
                             echo("success");
                         }
                     }else{
                         echo("Something went wrong");
                         $_SESSION['failed'] = "Plesae check a user failed to signup";
                     }
       
                }else{
                    echo "Password lenght cant be less than 5";
                }
            }
    }else{
        echo("Passwords Does not match");
    }
}else{
    echo("$email - This is not a valid email");
}
}else{
        echo "All input fields are required";
    }

?>