<!-- <span><i class="fas fa-eye"></i> <b class="numb">321</b> </span> -->
<?php
// here we are calling up all datas from the Table database meant to be in the blog carousel.

if(isset($_GET['page'])){
    $page = $_GET['page'];
}else{
    $page = 1;
}

$num_per_page = 24;
 $start_from = ($page-1)*$num_per_page;


$blog_sql =  "SELECT * FROM blog_posts ORDER BY blog_id DESC LIMIT  $start_from ,$num_per_page";
$result = mysqli_query($conn, $blog_sql);
$output = '';

if(mysqli_num_rows($result) > 0){
    // echo "Item(s) Found";
   while($row = mysqli_fetch_assoc($result)){

        $content = $row['blog_content'];
        (strlen($content) > 188) ? $text = substr($content, 0, 188).'...' : $text = $content;

        nl2br(html_entity_decode($text));
        

        $admin_id = $row['poster_id'];
        $blog_id = $row['blog_id'];

        $admin_writer = mysqli_query($conn, "SELECT * FROM admintable WHERE admin_id = $admin_id ");
        $num_comments = mysqli_query($conn, "SELECT * FROM comments WHERE blog_id = $blog_id ");

        $comment_count = mysqli_num_rows($num_comments); 

        $comments = '';

        if($comment_count == 1 || $comment_count == 0){
            $comments .= $comment_count ." Comment";
        }else{
            $comments .= $comment_count . " Comments";
        }
       

        $row_ad = mysqli_fetch_assoc($admin_writer);

        $output .= '
        <div class="card" data-aos="zoom-in" data-aos-delay="100">
        <div class="card-img w-100">
            <img src="./admin/php/blog/'. $row['blog_img'] .'" class="img-fluid w-80" style="width: 100%; height: 100%" alt="Blog posts">
        </div>
        <div class="card-body">
            <div class="info">
                     <span><img src="./admin/Uploads/'. $row_ad['img'] .'" class="rounded-circle img-fluid mt-0" style="width: 20px; height: 20px" alt="">&nbsp; '. $row_ad['FirstName']  .' '.  $row_ad['LastName'] .' </span>&nbsp;&nbsp;
                    <span><i class="fas fa-calendar-alt text-gray"></i>&nbsp; '. $row['time'] .'</span>&nbsp;&nbsp;
                    <span> '. $comments .'</span>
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
    echo "<h1 class='text-center text-light bg-danger'> ☹ Oops! No Blog post found</h1>";
}
echo $output;
?>