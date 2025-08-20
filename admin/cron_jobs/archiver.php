<?php
$conn = mysqli_connect('localhost', 'root', '', 'blog_tut');
include_once 'entryClass.php';

$entryClass = new EntryClass();

$sql = "SELECT* FROM blog_posts ORDER BY blog_id ASC LIMIT 1";
$result = mysqli_query($conn, $sql);

if($result){
    $fetch = mysqli_fetch_assoc($result);

 $blog_id = $fetch['blog_id'];
 $post_id = $fetch['post_id'];
 $blog_title = $fetch['blog_title'];
 $blog_content = $fetch['blog_content'];
 $blog_img = $fetch['blog_img'];
 $time = $fetch['time'];
 $blog_category = $fetch['blog_category'];
 $blog_type = $fetch['blog_type'];
 $poster_id = $fetch['poster_id'];

$entryClass->addEntry($blog_id, $post_id, $blog_title, $blog_content, $blog_img, $time, $blog_category, $blog_type, $poster_id);

if($entryClass){
    $delete = "DELETE FROM blog_posts WHERE post_id = {$post_id}";
    $query = mysqli_query($conn, $delete);


    if($query){
    $_SESSION['success'] = "Post with the title ($blog_title) has been archived";
    header("Location: ../allblog.php");
    }else{
        exit("Failed to execute query");
    }
}else{
    exit("Failed to archive");
}

}else{
    exit("No blog found for archive");
}



?>