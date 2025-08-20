<?php
// HERE WE ARE RUNNING THE EDIT VALUES FROM EDITBLOG.PHP

session_start();
require "config.php";


if(isset($_POST['updateProfile'])){
    
     $id = $_SESSION['admin_id'];
            
    $firstName =  $conn->real_escape_string($_POST['firstname']);
    $lastName = $conn->real_escape_string($_POST['lastname']);
    $conatct = $conn->real_escape_string($_POST['contact']);
    $wContact = $conn->real_escape_string($_POST['wContact']);

    $old_filename = $_POST['current_img'];
    $img_name = $_FILES['image']['name'];

    $update_filename = "";

    if($img_name != NULL){
        $image_extension = pathinfo($img_name, PATHINFO_EXTENSION);
        $filename = time() . $img_name . "." . $image_extension;

        $update_filename = $filename;

    }else{
        $update_filename = $old_filename;
    }


    if(!empty($firstName) && !empty($lastName)){
    
                $update = mysqli_query($conn, "UPDATE admintable SET 
                FirstName = '{$firstName}',
                LastName = '{$lastName}',
                img = '{$update_filename}',
                contact = '{$conatct}',
                wContact = '{$wContact}'
                 WHERE admin_id = {$id}");

                 if($update){
                     if($img_name != NULL){
                         if(file_exists('../Uploads/'.$old_filename)){
                            unlink("../Uploads/".$old_filename);
                            }else{
                                echo "Image is the same";
                            }
                            $extensions = ['png', 'jpeg', 'jpg', 'jfif'];
                    if(in_array($image_extension, $extensions) == true){
                        move_uploaded_file($_FILES['image']['tmp_name'], '../Uploads/'. $update_filename);
                    }else{
                        echo "File not called";
                    }
                }
                $_SESSION['success'] = "Your profile has been updated sucessfully";
                header("Location: ../index.php");
                }else{
                    $_SESSION['failed'] = "Something went wrong";
                    header("Location: ../index.php");
                } 
    }else{
        echo("All input fields are required");
            }
}
?>