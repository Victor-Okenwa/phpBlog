


<?php
$_SESSION['success'] = "Restored!";

include_once 'restoreClass.php';
$conn = mysqli_connect('localhost', 'root', '', 'blog_tut');

$entryClass = new RestoreClass();

$sql = "SELECT* FROM archive where arch_id = {$_SESSION['blog_arch_id']} LIMIT 1";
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

$entryClass->restore($blog_id, $post_id, $blog_title, $blog_content, $blog_img, $time, $blog_category, $blog_type, $poster_id);

if($entryClass){
    $delete = "DELETE FROM archive WHERE post_id = {$post_id}";
    $query = mysqli_query($conn, $delete);


    if($query){
       
    }else{
        exit("Failed to execute query");
    }
}else{
    exit("Failed to archive");
}

}else{
    exit("No blog found for archive");
}

return "<h1>Post restored</h1>";
?>