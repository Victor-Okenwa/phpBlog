<?php

session_start();
include_once "connectionClass.php";
class RestoreClass extends connectionClass{
    function restore($blog_id, $post_id, $blog_title, $blog_content, $blog_img, $time, $blog_category, $blog_type, $poster_id){
        $insert = "INSERT INTO blog_posts (blog_id, post_id, blog_title, blog_content, blog_img, time, blog_category, blog_type, poster_id) VALUES ($blog_id, $post_id,  '$blog_title', '$blog_content', '$blog_img', '$time', '$blog_category', '$blog_type', $poster_id)";
        
        $this->query($insert);
    }
}

if(isset($_SESSION['blog_arch_id'])){
header("Location: restorer.php");
}else{
    exit("No id found");
}
?>