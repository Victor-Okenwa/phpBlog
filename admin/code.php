
<?php
include_once "includes/header.php";
session_start();

include "php/config.php";


if(isset($_POST['registerbtn'])){
$firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
$lastname = mysqli_real_escape_string($conn,$_POST['lastname']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = mysqli_real_escape_string($conn,$_POST['password']);
$cpassword = mysqli_real_escape_string($conn, $_POST['confirmpassword']);
$hash = password_hash($password, PASSWORD_BCRYPT);
$contact = mysqli_real_escape_string($conn, $_POST['contact']);
$wContact = mysqli_real_escape_string($conn, $_POST['wContact']);

    if(!empty($firstname) && !empty($lastname) && !empty($email) && !empty($password) && !empty($cpassword)){

        if($password === $cpassword){
   
            if(filter_var($email, FILTER_VALIDATE_EMAIL)){
                // Checking if email already exits
                $sql = mysqli_query($conn, "SELECT email FROM admintable WHERE email = '{$email}'");
                if(mysqli_num_rows($sql) > 0){
                    echo("$email - Already exists, please choose another email");
                }else{
                    if(isset($_FILES['image'])){
                        // Validating img
                        $img_name = $_FILES['image']['name']; //getting user uploaded img name
                        $img_type = $_FILES['image']['type']; //getting user uploaded img type
                        $tmp_name = $_FILES['image']['tmp_name']; 

                        $img_explode = explode('.', $img_name);
                        $img_ext = end($img_explode);

                        $extensions = ['png', 'jpeg', 'jpg', 'jfif']; //these are some valid extensions
                        if(in_array($img_ext, $extensions) === true){
                            $time = time();

                            $new_img_name = $time.$img_name;
                            if(move_uploaded_file($tmp_name, "Uploads/".$new_img_name)){

                                $rand_key = rand(time(), 100000000);

                                $rand_id = rand(time(), 140093);

                                // Now inserting data to data base
                                $sql = "INSERT INTO admintable (unique_id, FirstName, LastName, Email, Password, img, contact, wContact, passkey) 
                                VALUES ( {$rand_id},'{$firstname}','{$lastname}', '{$email}', '{$hash}', '{$new_img_name}', '{$contact}', '{$wContact}', '{$rand_key}')";
                                $query = mysqli_query($conn, $sql);

                                if($sql){
                                    $sql2 = mysqli_query($conn, "SELECT * FROM admintable WHERE email = '{$email}'");
                                    if(mysqli_num_rows($sql2) > 0){
                                        $row = mysqli_fetch_assoc($sql2);
                                        // $_SESSION['admin_id'] = $row['admin_id'];
                                       $_SESSION['success'] = "Successfully created a new admin data";

                                        header('location: register.php');
                                    }
                                }else{
                                    header('location: register.php');
                                    $_SESSION['failed'] = "Failed to create new admin data";
                                }

                            }else{
                                echo("Image must be 'png', 'jpeg', 'jpg', 'jfif'");
                            }
                }else{
                    echo "Please select an Image file";
                }
            }
        }

        }else{
            echo("$email - This is not a valid email");
        }
        }else{
            echo("Password does not match confirm password");
        }
}else{
    echo("All input fields are required");
}

}
?>

<!-- ======================= For Delete  ==================== -->
<?php
    echo $delete_id = $_POST['del_id'];
    // echo $delete_id; 
    // echo $delete_id; 
        if(isset($_POST['deleteBtn'])){
            // $sql_users =  "DELETE FROM register WHERE id = '{$delete_id}'";
            $query_users = mysqli_query($conn, $sql_users);

           if( mysqli_num_rows($query_users) < 0){
        
           if($query_users){
               echo('<img src="./gifs/Fidget-spinner.gif"  class="img-fluid" id="loader" style="display: none;" alt=""> ');
                        $_SESSION['success'] = "User has been sucessfully deleted";
                        header("Location: users.php");
                    }else{
                        $_SESSION['failed'] = "The function did not perform due to internal errors";
                        header("Location: users.php");
                    }
                }else{
                    $_SESSION['failed'] = "The id $delete_id was not found in the database";
                    header("Location: users.php");
                }
            }
        ?>
        <?php

?>



