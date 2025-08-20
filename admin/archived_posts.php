<?php
 session_start();
 include_once "php/config.php";
 
  if(!isset($_SESSION['admin_id'])){
     header("Location: ../login.php");
 }else{
    $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
    $row_admin = $sql_admin->fetch_assoc();
    
}
 include('includes/header.php');
 include('includes/navbar.php');

  $admin_rank = $row_admin['admin_rank'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<div class="container-fluid ">
        <!-- Data Example -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

<!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
        <form class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="search" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2" name="name"  id="search">
                            <div class="input-group-append">
                                <button class="btn btn-primary disabled" type="button" name="searchBtn">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                           <!-- Topbar Navbar -->
<ul class="navbar-nav ml-auto">
    <div class="topbar-divider d-none d-sm-block"></div>

<!-- Nav Item - User Information -->
<li class="nav-item dropdown no-arrow">
    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $row['FirstName']." ". $row['LastName']  ?></span>
        <img class="img-profile rounded-circle"src="Uploads/<?php  echo $row['img'] ?>">
    </a>
    <!-- Dropdown - User Information -->
    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="userDropdown">
        <a class="dropdown-item" href="./profile.php">
            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
            Profile
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
            Logout
        </a>
    </div>
</li>

</ul>
        </nav>
            <div class="card-body">
                <h2 class="alert text-center border border-default text-success bg-gray-100" role="alertdialog">Each Post will be deleted after 30days</h2>
                <?php
                if(isset($_SESSION['success']) && $_SESSION['success'] != ' '){
                    echo '<h2 class-"bg-danger"> '. $_SESSION['success']. ' </h2>';
                    unset($_SESSION['success']);
                }
                if(isset($_SESSION['failed']) && $_SESSION['failed'] != ' '){
                    echo '<h2 class="bg-primary"> '. $_SESSION['failed']. ' </h2>';
                    unset($_SESSION['failed']);
                }
                ?>
                <div class="table-responsive">
                <?php
                            include "php/config.php";
                            $results_per_page = 2;
                            $sql_blog= "SELECT * FROM archive";
                            $query_blog= mysqli_query($conn, $sql_blog);
                            $number_of_results = mysqli_num_rows($query_blog);

                            if($number_of_results >= 15){
                                $results_per_page = 5;
    
                            }elseif($number_of_results >= 50){
                                $results_per_page = 10;
                                
                            } elseif($number_of_results >= 100){
                                $results_per_page = 20;
                        
                            } elseif($number_of_results >= 200){
                                $results_per_page = 100;
                            
                            } elseif($number_of_results >= 1000){
                                $results_per_page = 500;
    
                            } elseif($number_of_results >= 5000){
                                $results_per_page = 4000;
                            
                            } elseif($number_of_results >= 40000){
                                $results_per_page = 10000;
                            
                            }
                              $number_of_pages = ceil($number_of_results/$results_per_page);
    
    
                                if(!isset($_GET['page'])){
                                    $page = 1;
                                }else{
                                    $page = $_GET['page'];
                                    $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> '. $_GET['page'] .' of '. $number_of_pages .' </span>';
                                }
                                
                                $this_page_first_result = ($page-1)*$results_per_page;
                                $sql_blog= "SELECT * FROM archive ORDER BY arch_id desc LIMIT " . $this_page_first_result  .' , '.  $results_per_page;
                                $query_blog= mysqli_query($conn, $sql_blog);
                        ?>
                          <div id="txt"> <img src="./gifs/Fidget-spinner.gif"  class="img-fluid" id="loader2" style="display: none;" height="30px" width="40px" alt="" /></div>
                          <?php  
                            if($admin_rank != NULL){
                            ?>                  
                                                <button type="submit" data-toggle="modal" data-target="#clear" class="mr-5 btn btn-danger" name="delete_multiple_data">
                                                    Clear All data
                                                </button>
                                            <?php  }else{} ?>

                                            <div class="modal fade" id="clear" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                    <div class="modal-body">
                                                    <h5 class="modal-title" id="exampleModalLabel">
                                                        <div  class="bg-danger text-center text-light">
                                                            <p>Warning!</p>
                                                            This will clear all archived Blogs.
                                                            It is non retrievable as soon as it is cleared
                                                        </div>
                                                        </h5>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#clear" data-bs-dismiss="modal">Close</button>
                                                        <button data-toggle="modal" data-target="#clear2" class="btn btn-primary">Clear</button>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="clear2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                    <div class="modal-body">
                                                    <h5 class="modal-title" id="exampleModalLabel">
                                                        <div  class="bg-danger text-center text-light">
                                                            <h1>Are you sure you would like to run this command?</h1>
                                                        </div>
                                                        </h5>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#clear2" data-bs-dismiss="modal"><i class="fa fa-times"></i> No</button>
                                                    <form action="blog_seek.php" method="POST">
                                                        <button type="submit" name="clearDataBtn" class="btn btn-primary" id="archive"><i class="fa fa-check"></i> YES</button>
                                                    </form>
                                                </div>
                                                    </div>
                                                </div>
                                            </div>

                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                            <?php  
                            // if($admin_rank != NULL){
                            ?>
                            <!-- <th> Check </th> -->
                                <?php  //}else{} ?>
                                <th>Arch id</th>
                                <th>Blog id</th>
                                <th>Title</th>
                                <th>Create Date</th>
                                <th>Archived since</th>
                                <th>Blog category</th>
                                <th>Blog type</th>
                                <th>Blog Img</th>
                                <th>Poster</th>
                                <th>RESTORE</th>
                                <th>DELETE</th>
                            </tr>
                        </thead>
                        <tbody id="output">
                      
                            <?php 
                            if(mysqli_num_rows($query_blog) > 0){

                                while($row_blog = mysqli_fetch_assoc($query_blog)){

                                    ?>
                            <tr>
                                <?php  
                            if($admin_rank != NULL){
                            ?>
                                <?php  }else{} ?>
                                <td><?php echo $row_blog['arch_id']; ?> </td>
                                <td><?php echo $row_blog['blog_id']; ?> </td>
                                <td><?php echo $row_blog['blog_title'] ?></td>
                                <td><?php echo $row_blog['time']; ?></td>
                                <td><?php echo $row_blog['time_stamp']; ?></td>
                                <td><?php echo $row_blog['blog_category']; ?></td>
                                <td><?php echo $row_blog['blog_type']; ?></td>
                               <td> <img src="php/Blog/<?php echo $row_blog['blog_img']; ?>" class="rounded-circle" style="width: 50px; height: 50px" alt=""></td>
                               <?php  $poster_id = $row_blog['poster_id']; ?>

                               <?php  $query_poster = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = $poster_id");
                              $row_poster = mysqli_fetch_assoc($query_poster);
                            //   echo $admin_rank = $row_poster['admin_rank'];
                               ?>
                               <td>  <?php  echo $row_poster['FirstName'] ." ". $row_poster['LastName'] ?> </td>
                               <!-- EDIT BLOG -->
<td>
<?php if($_SESSION['admin_id'] == $poster_id ||$admin_rank != NULL){  ?>
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">
                <form action="blog_seek.php" method="POST">
                <input type="number" name="restoreId" value="<?php  echo($row_blog['arch_id']); ?>" >
                <input type="submit" value="Restore" name="callRestore" class="btn btn-success" >
            </form>
<?php } else{
    ?>
<h6>Post can only be restored by poster or chief admin</h6>
    <?php
}
?>
    </h6>
</div>
</td>

<!-- DELETE -->
    <td>
    <?php if($_SESSION['admin_id'] == $poster_id ||$admin_rank != NULL){  ?>
                 <a  href="delete.php?blog_id=<?php echo $row_blog['post_id'] ?>" type="button" class="btn btn-danger">Delete </a>
<?php  }else{ ?>
    <h6>Post only deletable by poster or main_admin</h6>
<?php  } ?>
        </h6>
</td>
<td style="display:none;"  id="loader" ><img src="./gifs/Fidget-spinner.gif" id="loader" width="50" height="50" style="display:none;" alt=""></td>
</tr>
<?php    
        } 
        for($page=1; $page<=$number_of_pages; $page++) {
            echo '<a href="archived_posts.php?page= ' . $page .  ' "  class="btn"> ' . $page . '</a> ';
        }     
        if(!isset($page_len)){
         echo   $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> 1 of '. $number_of_pages .' </span>';
               }else{
                   echo  $page_len;
               }
    }else{
        echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";

    }
    ?>
</tbody>
</table>
</div>
</div>

<?php
 include('includes/scripts.php');
 include('includes/footer.php');
?>
<script type="text/javascript">
    $(document).ready(function(){
        var  name =  $("#search");
        $("#search").focus(),
        $("#search").keypress(function(){
            $.ajax({
                type: 'POST',
                url: 'php/search_archive.php',
                data:{
                    name: 1,
                    title:  $("#search").val(),
                },
                beforeSend: function(){
                    $('#loader').show();
                },
                success:function(data){
                    $("#output").html(data);
                    $('#loader').hide();
                }
            });
        });
    });


function toggleCheckBox(box){
var blog_id = $(box).attr("value");


if($(box).prop("checked") == true){

    var visible = 1;
        // $("#txt").html(" <h4 class='bg-success text-light text-center p-1'> Box(es) has been checked </h4>");

}else{
    var visible = 0;
}

var data = {
    "search_data" : 1,
    "blog_id": blog_id,
    "visible": visible,
};
$.ajax({
    type: "post",
    url: "php/checkbox.php",
    data: data,
    // beforeSend: function(){
    //     $('#loader2').show();
    // },
    success: function(response){
        $("#txt").html(" <h4 class='bg-success text-light text-center p-1'> Box(es) has been checked or unchecked </h4>");
    
        // $('#loader').hide();
    }

})
}
</script>
  <script>
        $("#summernote").summernote({
            placeholder: 'Hello Boostrap 4',
            tabsize: 2,
            height: 100
        });
    </script>