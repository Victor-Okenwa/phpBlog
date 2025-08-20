<?php

// RUNNING THE CREATE BLOG FUNCTION, THIS PAGE CREATES A BLOG

session_start();
include_once "config.php";


$blogTitle =  mysqli_real_escape_string($conn,$_POST['blogTitle']);
$blogContent = mysqli_real_escape_string($conn, $_POST['Blog_content']);
$blogType = mysqli_real_escape_string($conn, $_POST['Blog_type']);
$blogCategory = mysqli_real_escape_string($conn,$_POST['Blog_category']);
$allow = mysqli_real_escape_string($conn,$_POST['altVal']);

if(isset($_POST['create_blog'])){

    if(!empty($blogTitle) && !empty($blogContent) && !empty($blogCategory)){

        if($blogCategory == "Education" || $blogCategory == "News" || $blogCategory == "Science" ||  $blogCategory == "Fashion"){
            if($blogType == "Special" || $blogType == "None"){           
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
                        $rand_id = rand($time, 123456);
    
                        $date = date("F, j, Y");

                        $poster_id = $_SESSION['admin_id'];
                        $new_img_name = $time.$img_name;
                        
                    
                        $sql = "INSERT INTO blog_posts(post_id, blog_title, blog_content, blog_img, time, blog_category, blog_type, poster_id, visible) 
                        VALUES ({$rand_id},'{$blogTitle}','{$blogContent}', '{$new_img_name}', '{$date}', '{$blogCategory}', '{$blogType}', {$poster_id}, '{$allow}')";
                        $query = mysqli_query($conn, $sql);
                       
                        if($query){
                                  
                                if(move_uploaded_file($tmp_name, "blog/".$new_img_name)){
                                    echo("File uploaded");
                                    // Now inserting data to data base
                                }else{
                                    echo("Image must be 'png', 'jpeg', 'jpg', 'jfif'");
                                }
                                $_SESSION['success'] = "! &nbsp A New blog has been created";
                                echo("<img src='./gifs/4 fading blocks.gif'");
                                echo("Created moving to index");
                                header("Location: ../create.php");
                                }else{
                                    echo("Something went wrong");
                                    $_SESSION['failed'] = "Blog Failed to create blog due to internal errors";
                                    // header("Location: ../create.php");
                                    // exit();
                                }
                            }
            }else{
                echo "Please select an Image file";
                 }

                }else{
                    echo("Blog type Must be either Special or empty");
                }

                }else{
                    echo("Category Must be either Education or News or Science or Fashion");
                }
             } else{
    echo("All input fields are required");
        }

}
?>