<?php

//  Here we run all profile and image based pluggings for the user

session_start();

require "config.php";


if(isset($_POST['Upload_image'])){

    $email = $_SESSION['email'];

    $sql = mysqli_query($conn, "SELECT * FROM register WHERE Email = '{$email}'");

    if(mysqli_num_rows($sql) > 0){

        if(isset($_FILES['image'])){
            echo $pre_img = $_POST['pre_img'];
            $img_name = $_FILES['image']['name']; //getting user uploaded img name
            $img_type = $_FILES['image']['type']; //getting user uploaded img type
            $tmp_name = $_FILES['image']['tmp_name']; // this temporary name is used to save it in our folder

            //lets explode image and get the last extension like jpg
            $img_explode = explode('.', $img_name);
            $img_ext = end($img_explode); //here we get the extension of the user uploded image

            $extensions = ['png', 'jpeg', 'jpg', 'jfif']; //these are some valid extensions

            if(in_array($img_ext, $extensions) === true){
                       // lets move uploaded file to a folder
                       $time = time();
                        $new_img_name = $time.$img_name;
                            $sql2 = mysqli_query($conn, "UPDATE register SET
                                img  = '{$new_img_name}' 
                                WHERE Email = '$email'");
                            if($sql){
                                $row = mysqli_fetch_assoc($sql);
                                $img = $row['img'];
                        if(move_uploaded_file($tmp_name, "Upload/".$new_img_name)){

                            if(file_exists("Upload/".$pre_img)){
                                unlink('Upload/'.$pre_img);
                            }

                                header("Location: ../index.php");
                            }

                        }else{
                            echo('Sorry file did not upload');
                        }

            }else{
                echo "Image must be a JPG, PNG, JPEG of JFIF";
            }
            
        
        }else{
            echo "Select an image file";
        }    

    }else{
        echo('Please signin with a valid email');
    }
}

?>


<!-- ==================== Delete profile ====================== -->

<?php

if(isset($_POST['deleteProfile'])){
    $email = $_SESSION['email'];

    echo $pre_img = $_POST['pre_img'];

    $sql = mysqli_query($conn, "SELECT * FROM register WHERE Email = '{$email}'");
    if(mysqli_num_rows($sql) > 0){

        $row = mysqli_fetch_assoc($sql);


        echo $row['FirstName'];

        $path = "Upload/". $row['img'] ." ";
        
        if(file_exists("Upload/".$pre_img)){
            unlink('Upload/'.$pre_img);
        }else{
            
        }

        $sql2 = mysqli_query($conn, "UPDATE register SET
                                img  = '0'
                                WHERE Email = '$email'");

    if($sql2){
        $_SESSION['img_success'] = "Your profile was has been deleted sucessfully";
        header("LOcation: ../index.php");
    }else{
        $_SESSION['img_failed'] = "Profile not deleted due to internal issues";
        header("LOcation: ../index.php");
    }
    }
}

?>