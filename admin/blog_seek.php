<?php

// IN THIS FILE WE ARE CALLING THE ID FOR THE BLOG SO WE CAN EDIT

session_start();

require_once "php/config.php";

if(isset($_POST['Call_id'])){
    $edit_id = htmlspecialchars($_POST['edit_id']);
    echo $edit_id;

    $seek_sql = mysqli_query($conn,"SELECT* FROM blog_posts WHERE blog_id = $edit_id");

    if(mysqli_num_rows($seek_sql) > 0){
       while($fetch_data = mysqli_fetch_assoc($seek_sql)){
        $_SESSION['blog_seek_id'] = $fetch_data['blog_id'];
        }
        echo ' <h2>Found id in table database Moving to Edit Track Point <br></h2>';
        
        echo '<img src="./gifs/Fidget-spinner.gif" id="loader" width="50" height="50" alt="">';

         header("Location: editblog.php");
    }else{
        echo "Id not found";
    }

}elseif(isset($_POST['callRestore'])){
    $restoreId = htmlspecialchars($_POST['restoreId']);
    $restoreId;

    $seek_arch = mysqli_query($conn,"SELECT* FROM archive WHERE arch_id = $restoreId");

    if(mysqli_num_rows($seek_arch) > 0){
       while($fetch_data = mysqli_fetch_assoc($seek_arch)){
       echo $_SESSION['blog_arch_id'] = $fetch_data['arch_id'];
        }
        echo ' <h2>Found id in table database Moving to Restore Track Point <br></h2>';
        
        echo '<img src="./gifs/Fidget-spinner.gif" id="loader" width="50" height="50" alt="">';

         header("Location: cron_jobs/restoreClass.php");
    }else{
        echo "Id not found";
    }
}elseif(isset($_POST['archiverBtn'])){
    $archiveID = $conn->real_escape_string($_POST['sendToArchive']);

    $search_in_db = $conn->query("SELECT* FROM blog_posts WHERE post_id = $archiveID");

    if(mysqli_num_rows($search_in_db) > 0){
        $fetch = mysqli_fetch_assoc($search_in_db);
        $blog_id = $fetch['blog_id'];
        $post_id = $fetch['post_id'];
        $blog_title = $fetch['blog_title'];
        $blog_content = $fetch['blog_content'];
        $blog_img = $fetch['blog_img'];
        $time = $fetch['time'];
        $blog_cat = $fetch['blog_category'];
        $blog_type = $fetch['blog_type'];
        $poster = $fetch['poster_id'];
        $send_in_archive = mysqli_query($conn, "INSERT INTO archive (blog_id, post_id, blog_title, blog_content, blog_img, time, blog_category, blog_type, poster_id) 
                                       VALUES ($blog_id, $post_id, '$blog_title', '$blog_content', '$blog_img', '$time', '$blog_cat', '$blog_type', $poster)");
        if($send_in_archive){
           $clear = mysqli_query($conn, "DELETE FROM blog_posts WHERE blog_id = $blog_id");

           if($clear){
               header("location: allblog.php");
                $_SESSION['success'] = "Post has been Archived!";
           }
        }
    }else{
        print('<h1>The post was not found in Blog database</h1>');
    }


}elseif(isset($_POST['clearDataBtn'])){
    $sql = mysqli_query($conn, "SELECT * from archive");

    if($fetch = mysqli_num_rows($sql) > 0){
        while($fetch = mysqli_fetch_assoc($sql)){
             echo $blog_img = $fetch['blog_img'] .'<br>';
            
             $deleteAll = mysqli_query($conn, "DELETE FROM archive");

             if($deleteAll){
                if(file_exists('php/blog/'.$fetch['blog_img'])){
                    unlink("php/blog/". $fetch['blog_img']);
                    header("location: archived_posts.php");
                }
                $_SESSION['success'] = "Blogs has been cleared successfully and can't be retrived";
             }
             
        }
    }else{
        header("location: archived_posts.php");
        $_SESSION['failed'] = "Looks like the Archive database is empty!";
    }
}

?>