<?php
session_start();
include "./php/config.php";

if(isset($_SESSION['id']) || isset($_SESSION['admin_id'])){
  
}else{
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>Cannot reply if not signed in</h1>";
    exit();  
}

if(isset($_SESSION['id']) && isset($_SESSION['admin_id'])){
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>Cannot reply if not signed in</h1>";
}
if(!isset($_GET['comment_id'])){
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>No comment tag found, go back!</h1>";
    exit();
}
if(!isset($_GET['blog_id'])){
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>No blog tag found, go back!</h1>";
    exit();
}
if(isset($_GET['comment_id'])){
    $comID = $_GET['comment_id'];
 $blogID = $_GET['blog_id'];
    $sql_comment = $conn->query("SELECT* FROM comments WHERE commentID = $comID");
    $fetch = mysqli_fetch_assoc($sql_comment);


    $sql_get = $conn->query("SELECT* FROM comments INNER JOIN register ON comments.userID = register.unique_id WHERE commentID = $comID");
    $sql_get2 = $conn->query("SELECT* FROM comments INNER JOIN admintable ON comments.uniqueID = admintable.unique_id WHERE commentID = $comID");
    $get = mysqli_fetch_assoc($sql_get);
    $get2 = mysqli_fetch_assoc($sql_get2);
    
    
    if(isset($_POST['Btn'])){
        $commentID = $conn->real_escape_string($_POST['comment_id']);
        $userID = $conn->real_escape_string($_POST['user_id']);
        $blogID = $conn->real_escape_string($_POST['blog_id']);
        $reply = $conn->real_escape_string($_POST['comment']);
        $reply_name = $conn->real_escape_string($_POST['to']);
        if($reply !== ""){
            if(isset($_SESSION['id'])){
                $sql = mysqli_query($conn, "INSERT INTO replies (commentID, blogID, userID, uniqueID, reply, createdOn, ref_id, ref_name) VALUES($commentID, $blogID, $userID, '0', '$reply', NOW(), $commentID, '$reply_name')");
            }elseif(isset($_SESSION['admin_id'])){
                $sql = mysqli_query($conn, "INSERT INTO replies (commentID, blogID, userID, uniqueID, reply, createdOn, ref_id, ref_name) VALUES($commentID, $blogID, '0', $userID, '$reply', NOW(), $commentID, '$reply_name')");
            }
            if($sql){
                $_SESSION['success'] = " Reply was successful going back to blog page";
                header("Location: view.php?blog_id=".$blogID."");
            }else{
                $_SESSION['failed'] = "😥 $reply Reply post Unsuccessful";
            }
        }else{
            $_SESSION['failed'] = "😥Reply area cannot ne left empty";
        }
    }
}else{
    echo "<h2> No comment id found </h2>";
    $fetch['comment'] = "No comment id found";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="./css/all.css">

<link rel="stylesheet" href="./css/owl.carousel.min.css" />

<link rel="stylesheet" href="./css/owl.theme.default.css" />

<link rel="stylesheet" href="./css/boot4.css" />

<link rel="stylesheet" href="./css/index.css" />

<link rel="stylesheet" href="./css/view.css" />

<link rel="stylesheet" href="./css/comment.css">
    <title>Document</title>
</head>
<body>
    <div class="  mt-5" id="commentEdit" tabindex="-1" aria-labelledby="">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
          <h3 class="modal-title text-center" id="">Replying comment to <?php 
          if($get){
            echo $name = $get['FirstName'] ." ". $get['LastName'];
          }else
         echo $name = $get2['FirstName'] ." ". $get2['LastName']; ?> <i style="font-size: 12px;"></i></h3>
      </div>
      <p class="p-2" style="font-size: 20px;"><?php echo $fetch['comment'];?></p>
    <form action="" method="POST">
        <div class="modal-body">
            <div class="form-group mr-2 pr-2">
            <input type="text" hidden  id="comID"   name="comment_id" value="<?php echo $_GET['comment_id'] ?>">
            <input type="text" hidden id="blogID"   name="blog_id" value="<?php echo $_GET['blog_id'] ?>">
            <input type="text" hidden id="userID"   name="user_id" value="<?php 
                if(isset($_SESSION['id'])){
                     echo $_SESSION['unique_id'];
                    }elseif(isset($_SESSION['admin_id'])){
                 echo $_SESSION['unique_id']; } ?>" />
                <input type="text" hidden name="to" value="<?php echo $name ?>">
                <textarea class="p-2" style="font-size: 18px" name="comment" id="editArea" cols="60" rows="5"></textarea>
            </div>
            <p id="info1" class="text-danger">
                <?php  
                if(isset($_SESSION['failed']) && $_SESSION['failed'] !== ""){
                        echo $_SESSION['failed'];
                        unset($_SESSION['failed']);
                    } 
                    ?>
            </p>
            <p id="info2" class="text-success">
                <?php 
                    if(isset($_SESSION['success']) && $_SESSION['success'] !== ""){
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                    }
                ?>
            </p>
        </div>
      <div class="modal-footer">
        <a href="./view.php?blog_id=<?php echo $_GET['blog_id'] ?>" class="btn btn-secondary"> <i class="fa fa-times"></i> Back</a>
        <button type="submit" name="Btn" class="btn btn-danger" id="reply"> <i class="fa fa-check"></i> Reply</button>
      </div>
    </form>
    </div>
  </div>
</div>


<script src="./js/jquery-3.2.1.min.js"></script>

<script src="./js/owl.carousel.min.js"></script>

<script src="./js/bootstrap4.js"></script>

<script>
    $(document).ready(function(){
        $('#editArea').focus();
        // var editBtn = $('#editCom');

        // editBtn.on('click', function(){
        //     var editArea = $("#editArea").val();
            
        //     if(editArea !== ""){
        //         $.ajax({
        //             url: 'edit_comment.php',
        //             method: 'POST',
        //             dataType: 'text',
        //             data:{
        //                 Edit: 1,
        //                 comment: editArea
        //             },
        //             success: function(response){
        //                 $("#info2").html("Comment update was success");
        //                 window.location = window.location;
        //             }
        //         })
        //     }else{
        //         alert("Comment area cannot be empty");
        //         window.location = window.location;
        //     }
        // });
    });
</script>
</body>
</html>