<?php

// session_start();
include "config.php";

$blog_sql = "SELECT* FROM blog_posts WHERE blog_title LIKE '%{$_POST['title']}%' OR blog_category LIKE '%{$_POST['title']}%'";

$blog_sql =  "SELECT * FROM blog_posts WHERE blog_title LIKE '%{$_POST['title']}%' OR blog_category LIKE '%{$_POST['title']}%' ORDER BY blog_id DESC LIMIT 50";
$result = mysqli_query($conn, $blog_sql);
$output = '';

if(mysqli_num_rows($result) > 0){
    // echo "Item(s) Found";
   while($row = mysqli_fetch_assoc($result)){

        $content = $row['blog_content'];
        (strlen($content) > 188) ? $text = substr($content, 0, 188).'...' : $text = $content;

        nl2br(html_entity_decode($text));
        

        $admin_id = $row['poster_id'];

        $admin_writer = mysqli_query($conn, "SELECT * FROM admintable WHERE admin_id = $admin_id ");

        $row_ad = mysqli_fetch_assoc($admin_writer);



        $output .= '
        <div class="m-auto card col-lg-6 col-md-6 col-sm-12">
        <div class="card-img w-100 h-50">
            <img src="./admin/php/blog/'. $row['blog_img'] .'" class="img-fluid w-100 " alt="Blog posts">
        </div>
        <div class="card-body">
            <div class="info">
                     <span><img src="./admin/Uploads/'. $row_ad['img'] .'" class="rounded-circle img-fluid mt-0" style="width: 20px; height: 20px" alt="">&nbsp; '. $row_ad['FirstName']  .' '.  $row_ad['LastName'] .' </span>&nbsp;&nbsp;
                    <span><i class="fas fa-calendar-alt text-gray"></i>&nbsp; '. $row['time'] .'</span>&nbsp;&nbsp;
                    <span>7 Comments</span>
            </div>
            <div class="card-title">
                <h3>'. $row['blog_title'] .'</h3>
            </div>
            <div class="card-text">
                <p> &nbsp; &nbsp; '.$text.' </p>
            </div>
        </div>
        <div class="read-more">
        <a href="view.php?blog_id= '. $row['blog_id'] .' " class="btn" type="button">  Read More <i class="fa fa-arrow-right"></i></a>                   
     </div>
    </div>
    ';
}


}else{
    echo "<h1 class='text-center bg-danger'> No data found</h1>";
}
echo $output;
