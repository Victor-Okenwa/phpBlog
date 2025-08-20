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

<?php
session_start();
include "./php/config.php";

if(isset($_GET['comment_id']) && !isset($_GET['reply_id'])){
    $comID = $_GET['comment_id'];
 $blogID = $_GET['blog_id'];
    $sql_comment = $conn->query("SELECT* FROM comments WHERE commentID = $comID");
    
    $fetch = mysqli_fetch_assoc($sql_comment);
    
    if(isset($_POST['Btn'])){
        $newComment = $conn->real_escape_string($_POST['reply']);
        if($newComment !== ""){
            $update = mysqli_query($conn, "UPDATE comments SET comment = '{$newComment}' WHERE commentID = $comID");
            if($update){
                $_SESSION['success'] = "Comment update was successful going back to blog page";
                header("Location: view.php?blog_id=".$blogID."");
            }else{
                $_SESSION['failed'] = "😥 Comment post Unsuccessful";
            }
        }else{
            $_SESSION['failed'] = "😥Comment area cannot ne left empty";
        }
    }

?>
<body>
    <div class="  mt-5" id="commentEdit" tabindex="-1" aria-labelledby="">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
          <h3 class="modal-title text-center" id="">Edit your comment here</h3>
      </div>
    <form action="" method="POST">
        <div class="modal-body">
            <div class="form-group mr-2 pr-2">
                <textarea class="p-2" style="font-size: 18px; resize:none" name="comment" id="editArea" cols="60" rows="5"><?php echo $fetch['comment'];?></textarea>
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
        <button type="submit" name="Btn" class="btn btn-danger" id="editCom"> <i class="fa fa-check"></i> Edit</button>
      </div>
    </form>
    </div>
  </div>
</div>

<?php  
}elseif(isset($_GET['comment_id']) && isset($_GET['reply_id'])) {
    $comID = $_GET['comment_id'];
    $blogID = $_GET['blog_id'];
    $repID = $_GET['reply_id'];
       $sql_comment = $conn->query("SELECT* FROM replies WHERE replyID = $repID");
       
       $fetch = mysqli_fetch_assoc($sql_comment);
       if(isset($_POST['repBtn'])){
        $newReply = $conn->real_escape_string($_POST['reply']);
        if($newReply !== ""){
            $update = mysqli_query($conn, "UPDATE replies SET reply = '{$newReply}' WHERE replyID = $repID");
            if($update){
                $_SESSION['success'] = "Comment update was successful going back to blog page";
                header("Location: view.php?blog_id=".$blogID."");
            }else{
                $_SESSION['failed'] = "😥 Comment post Unsuccessful";
            }
        }else{
            $_SESSION['failed'] = "😥Comment area cannot ne left empty";
        }
    }

       ?>
           <div class="  mt-5" id="commentEdit" tabindex="-1" aria-labelledby="">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
          <h3 class="modal-title text-center" id="">Edit your Reply here</h3>
      </div>
    <form action="" method="POST">
        <div class="modal-body">
            <div class="form-group mr-2 pr-2">
                <textarea class="p-2" style="font-size: 18px; resize:none" name="reply" id="editArea" cols="60" rows="5"><?php echo $fetch['reply'];?></textarea>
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
        <button type="submit" name="repBtn" class="btn btn-danger" id=""> <i class="fa fa-check"></i> Edit Reply</button>
      </div>
    </form>
    </div>
  </div>
</div>
<?php
}

else{
    echo "<h2> No comment Tag found please go back</h2>";
    exit();
}
?>
</body>
</html>