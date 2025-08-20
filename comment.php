<?php
session_start();
include_once "php/config.php";

if(isset($_SESSION['id'])){
    $userid = $_SESSION['id'];
}elseif(isset($_SESSION['admin_id'])){
    $userid = $_SESSION['admin_id'];
}
$userid;

function createCommentRow($data){
    // global $conn;
    $response = '
    <div class="comment">
        <div class="user">'. $data['FirstName']  ." ". $data['LastName']  .' &nbsp;<span class="time">'. $data['createdOn'] .'</span>
        </div>
        <div class="userComment">'. $data['comment'] .'</div>
        <div class="reply"><a href="javascript:void(0)" data-commentID=" '. $data['id'] .' " onclick="reply(this)">REPLY</a></div>
        <div class="replies">';
        //  $sql = $conn->query("SELECT youtubereplies.id, name, comment, DATE_FORMAT(youtubereplies.createdOn, '%Y-%m-%d') AS createdOn FROM youtubereplies INNER JOIN yusers ON youtubereplies.userID = yusers.id where youtubereplies.commentID = '". $data['id'] ."'  ORDER BY youtubereplies.id desc LIMIT 1");
        //  while($dataR = $sql->fetch_assoc()){
        //     $response .= createCommentRow($dataR);
        // }
         $response .='
        </div>
    </div>
    ';
    return $response;
}

    if(isset($_POST['getAllComments'])){
        $start= $conn->real_escape_string($_POST['start']);

        $response = "";
        $sql = $conn->query("SELECT comments.id, comments.blog_id DATE_FORMAT(comments.createdOn, '%Y-%m-%d') AS createdOn FROM comments INNER JOIN register ON comments.userID = register.id  LIMIT 0, $start");
        while($data = $sql->fetch_assoc()){
            $response .= createCommentRow($data);
        }

            exit($response);
    }
    
?>