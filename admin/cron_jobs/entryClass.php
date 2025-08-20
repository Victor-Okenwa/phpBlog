<?php
// if($_GET['']){}
include_once 'connectionClass.php';
// global $con;
// if($_GET['archive_id'] != NULL){
//     function addEntry($blog_id, $post_id, $blog_title, $blog_content, $blog_img, $time, $blog_category, $blog_type, $poster_id){
        
//         $insert = "INSERT INTO archive (blog_id, post_id, blog_title, blog_content, blog_img, time, blog_category, blog_type, poster_id) VALUES ($blog_id, $post_id,  '$blog_title', '$blog_content', '$blog_img', '$time', '$blog_category', '$blog_type', $poster_id)";

//         $con->query($insert);

//     }
// }
class EntryClass extends connectionClass{
    function addEntry($blog_id, $post_id, $blog_title, $blog_content, $blog_img, $time, $blog_category, $blog_type, $poster_id){
        
            $insert = "INSERT INTO archive (blog_id, post_id, blog_title, blog_content, blog_img, time, blog_category, blog_type, poster_id) VALUES ($blog_id, $post_id,  '$blog_title', '$blog_content', '$blog_img', '$time', '$blog_category', '$blog_type', $poster_id)";
    
            $this->query($insert);

        }
    }
?>