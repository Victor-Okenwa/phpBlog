<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/bootstrap4.4.min.css">
  <title>Document</title>
</head>
<body>

<?php

// IN THIS FILE WE ARE CALLING THE ID

// AND ALSO TO DELETE

session_start();

require_once "php/config.php";

#---- FOR USER DELETE

if(isset($_GET['user_id'])){
  

  $_SESSION['user_id_get'] = $_GET['user_id'];
  $user_id = $_GET['user_id'];
  ?>
  
  <?php

if(isset($_REQUEST['deleteBtn'])){
   $id = mysqli_real_escape_string($conn, $_POST['idToDelete']);
   
   $sql_select = $conn->query("SELECT* FROM register where unique_id = $user_id");

   #User comments
   $comment_f_user = mysqli_query($conn, "SELECT * FROM comments WHERE userID = $user_id");
   $comment_num = mysqli_num_rows($comment_f_user);
   #user replies
   $reply_f_user = mysqli_query($conn, "SELECT * FROM replies WHERE userID = $user_id");
   $reply_num = mysqli_num_rows($reply_f_user);


   $fetch = $sql_select->fetch_assoc();
     if($sql_select){
       $delete_query = $conn->query("DELETE FROM register WHERE unique_id = {$_SESSION['user_id_get']}");
      if($delete_query){

        if($comment_num > 0){
          $delete_coms = $conn->query("DELETE FROM comments WHERE userID = $user_id");
        }

        if($reply_num > 0){
          $delete_repl = $conn->query("DELETE FROM replies WHERE userID = $user_id");
        }

        #---- TO DELETE USER PROFILE
        if($fetch['img'] !== '0'){
          if(file_exists('../php/Upload/'.$fetch['img'])){
            unlink('../php/Upload/'.$fetch['img']);
          }
         }else{
           $msg = "The user did not upload any image";
         }
         $msg = "User Not deleted";
         $_SESSION['success'] = "User was deleted successfully";
         header("Location: users.php");
      }else{
        $msg = "User Not deleted";
        $_SESSION['failed'] = "User Not deleted";
        header("Location: users.php");
      }
   }else{
     $msg = "Something went wrong";
   }

  }

include_once "includes/header.php";
?>
<div class="container border my-5 mt-5 px-2 py-5">
<div class="alert fa-2x text-center bg-warning" role="alert">
   <?php
    if(isset($msg) != ""){
      echo $msg;
    }else{
      echo $msg = 'Messages will show here';
    }
?> </div> 

<h3 class="text-center">Are you sure you want to delete the user with the id <?php echo $_GET['user_id']  ?>?</h3>
  <div class="d-flex mt-5" style="justify-content: center;">
    <a href="./users.php" class="btn btn-default ml-5"> <i class="fas fa-arrow-left"></i> Back</a>
    
    <form action="" method="POST">
      <input type="text" name=""   placeholder="<?php echo $_SESSION['user_id_get'] ?>">
      <input type="submit" name="deleteBtn" value="Delete User" class="btn btn-danger">
    </form>

  </div>
</div>


<?php
}elseif(isset($_GET['blog_id'])){

  $_SESSION['blog_id'] =$_GET['blog_id'];

  include_once "includes/header.php";
?>

<div class="container border  my-5 mt-5 px-2 py-5">
<div class="alert fa-2x text-center bg-warning" role="alert"> 
  <?php
  if(isset($msg) != ""){
    echo $msg;
  }else{
    echo $msg = 'Messages will show here';
  }
  ?>
</div>

<h3 class="text-center">Are you sure you want to delete this blog?</h3>
  <div class="d-flex mt-5" style="justify-content: center;">
    <a href="./allblog.php" class="btn btn-default ml-5"> <i class="fas fa-arrow-left"></i> Back</a>
    
    <form action="" method="POST">
      <input type="text" name="blogToDelete" hidden  placeholder="<?php echo $_SESSION['blog_id'] ?>">
      <input type="submit" name="deleteBtnBlog" value="Delete Blog" class="btn btn-danger">
    </form>
  </div>
</div>

<?php

if(isset($_REQUEST['deleteBtnBlog'])){
  $id = mysqli_real_escape_string($conn, $_POST['blogToDelete']);

  $sql_blog = $conn->query("SELECT* FROM blog_posts where post_id = {$_SESSION['blog_id']}");
  $data = $sql_blog->fetch_assoc();
    if($sql_blog){
      $delete_blog = $conn->query("DELETE FROM blog_posts WHERE post_id = {$_SESSION['blog_id']}");
     if($delete_blog){
         if(file_exists('php/blog/'.$data['blog_img'])){
            unlink("php/blog/". $data['blog_img']);
            $_SESSION['success'] = "Blog image was deleted";
         }else{
           $_SESSION['failed'] = "Blog Image not deleted";
         }
        $msg = "Blog deleted";
        $_SESSION['success'] = "Blog was deleted successfully";
        header("Location: allblog.php");
      } else{
         $msg = "User Not deleted";
         $_SESSION['failed'] = "Blog Not deleted";
         header("Location: allblog.php");
        }
  }else{
    $msg = "Something went wrong";
  }

 }

}

if(isset($_GET['admin_id'])){
   $adminID = $_GET['admin_id'];
  ?>

<h3 class="text-center">Are you sure you want to delete this admin?</h3>
  <div class="d-flex mt-5" style="justify-content: center;">
    <a href="./register.php" class="btn btn-default ml-5"> <i class="fas fa-arrow-left"></i> Back</a>
    
    <form action="" method="POST">
      <input type="text" name="blogToDelete" hidden  placeholder="<?php echo $adminID ?>">
      <input type="submit" name="deleteAdmin" value="Delete Admin" class="btn btn-danger">
    </form>
  </div>
</div>

<?php
  if(isset($_POST['deleteAdmin'])){
    $query_admin = $conn->query("SELECT * FROM admintable WHERE unique_id = $adminID");

    $data = mysqli_fetch_assoc($query_admin);
    if(mysqli_num_rows($query_admin) == 1){
      $delete_admin = $conn->query("DELETE FROM admintable where unique_id = $adminID");

      if($delete_admin){

        if(unlink("Uploads/".$data['img'])){
          $_SESSION['success'] = "Admin has been relieved from his duties";
          header('Location: register.php');
        }else{
          $_SESSION['failed'] = "Admin delete failed to occur";
        }
      }
    }

    echo "<img src='Uploads/".$data['img']."'>";
  }

}
?>

</body>
</html>