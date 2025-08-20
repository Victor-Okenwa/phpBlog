<?php
// HERE WE ARE RUNNING THE EDIT VALUES FROM EDITBLOG.PHP

session_start();
require "config.php";


if(isset($_POST['update_blog'])){
    
     $edit_id = $_SESSION['blog_seek_id'];
            
    $blogTitle =  $_POST['blogTitle'];
    $blogContent = $_POST['Blog_content'];
    $blogType = $_POST['Blog_type'];
    $blogCategory = $_POST['Blog_category'];

    $old_filename = $_POST['old_image'];
    $img_name = $_FILES['image']['name'];

    $update_filename = "";

    if($img_name != NULL){
        $image_extension = pathinfo($img_name, PATHINFO_EXTENSION);
        $filename = time() . $img_name . "." . $image_extension;

        $update_filename = $filename;

    }else{
        $update_filename = $old_filename;
    }

    if(!empty($blogTitle) && !empty($blogContent) && !empty($blogCategory)){
        
        if($blogCategory == "Education" || $blogCategory == "News" || $blogCategory == "Science" ||  $blogCategory == "Fashion"){

            if($blogType == "Special" || $blogType == "None"){

                $update = mysqli_query($conn, "UPDATE blog_posts SET 
                blog_title = '{$blogTitle}',
                 blog_content = '{$blogContent}',
                blog_img = '{$update_filename}',
                 blog_category = '{$blogCategory}',
                 blog_type = '{$blogType}'
                 WHERE blog_id = '{$edit_id}'");

                 if($update){
                     if($img_name != NULL){
                         if(file_exists('blog/'.$old_filename)){
                            unlink("blog/".$old_filename);
                            }
                            $extensions = ['png', 'jpeg', 'jpg', 'jfif'];
                    if(in_array($image_extension, $extensions) == true){
                        move_uploaded_file($_FILES['image']['tmp_name'], './blog/'. $update_filename);
                    }
                    $_SESSION['success'] = "Post updated sucessfully";
                    header("Location: ../editblog.php");
                 }
                }else{
                    $_SESSION['failed'] = "Something went wrong";
                    header("Location: ../editblog.php");
                }

            }else{
                echo "Blog type must be Special or left empty";
            }

        }else{
            echo "Only blog category Education, News, Science and Fashion are allowed";
            $_SESSION['failed'] = "Only blog category Education, News, Science and Fashion are allowed";
            header("Location: ../editblog.php");

        }

    }  else{
    echo("All input fields are required");
        }
}

?>