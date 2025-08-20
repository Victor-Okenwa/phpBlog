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
                                aria-label="Search" aria-describedby="basic-addon2" name="name" value="<?php echo $_GET['commentGet'] ?>"  id="search">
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
                <div class="bg-info fa-2x p-2 rounded-sm text-light text-center">All comments are not shown <h5>Use the search field for more</h5></div>
                <div class="card-body">
                <div class="table-responsive">
                <?php
                $sql_comment= "SELECT* FROM comments ORDER BY commentID desc LIMIT 50";
                $query_comment = mysqli_query($conn, $sql_comment);
                        ?>
    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
        <thead>
        <tr>
                <th>Blog id</th>
                <th>Comment</th>
                <th>Name</th>
                <th>Reply</th>
                <th>Posted On</th>
                <th>View</th>
                <th>DELETE</th>
            </tr>
        </thead>
        <tbody id="output">
                <?php 
                    if(mysqli_num_rows($query_comment) > 0){
                       while($fetch = mysqli_fetch_assoc($query_comment)){
                           $id_caller = $fetch['userID'];
                           $sql_user = mysqli_query($conn, "SELECT* FROM register WHERE unique_id = $id_caller");
                           $fetchUser = mysqli_fetch_assoc($sql_user);

                           
                           
                        ?>

                    <?php
                        if($id_caller == '0'){

                        }else{
                    ?>
                     <tr>
                        <td><?php echo $fetch['blog_id'] ?></td>
                        <td><?php echo $fetch['comment'] ?></td>
                        <td><?php
                        $name = $fetchUser['FirstName'] ." ". $fetchUser['LastName'];
                          echo $name ?></td>
                          <td>NO</td>
                        <td><?php  echo $fetch['createdOn'] ?></td>
                        <td><a href="../view.php?blog_id=<?php echo $fetch['blog_id'] ?>" class="btn btn-warning" style="font-size: 14px;" target="_blank">View</a></td>
                        <td><a href="" class="btn btn-danger" style="font-size: 14px;">Delete comment</a></td>
                        <tr>

                        <?php
                                
                           } 
                        }
                    }else{
                        echo "<h2> No comment was found</h2>";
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

        if(name.val() != null){
            $.ajax({
                type: 'POST',
                url: 'php/comment_search.php',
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
        }) 
        }
        $("#search").focus();
        $("#search").keypress(function(){
            $.ajax({
                type: 'POST',
                url: 'php/comment_search.php',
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

</script>
