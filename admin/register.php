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


<div class="container-fluid ">
        <!-- Data Example -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

<!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
        <form class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" action="./php/search_admin.php" method="post">
            <div class="input-group">
                <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                    aria-label="Search" aria-describedby="basic-addon2" name="name"  id="search">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="button" name="searchBtn">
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

<!-- Modal -->
<div class="modal fade" id="addadminprofile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close rounded" data-bs-dismiss="modal" data-toggle="modal" data-target="#addadminprofile" aria-label="Close"><i class="fas fa-times"></i></button>
      </div>
      <form action="code.php" method="POST" enctype="multipart/form-data" id="registerForm">
        <div class="modal-body">
            <!-- <div class="error-txt bg-danger py-2 px-2 text-light text-center"></div> -->
              <div class="form-group">
                <label>Username</label>
                    <input type="text" name="firstname" class="form-control" placeholder="Enter First Name" required>
                    <input type="text" name="lastname" class="form-control" placeholder="Enter Surname" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                    <input type="text" name="email" class="form-control" placeholder="Enter Email" required>
            </div>
            <div class="form-group field">
                <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                    <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password" required>
            </div>
            <div class="form-group">
                <label>Contact</label>
                    <input type="number" name="contact" class="form-control" placeholder="Admin contact (optional)">
            </div>
            <div class="form-group">
                <label>Whatsapp Contact</label>
                    <input type="number" name="wContact" class="form-control" placeholder="Admin Whatsapp contact (optional)">
            </div>
            <div class="form-group">
                    <input type="file" name="image" required>
            </div>

        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#addadminprofile" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="registerbtn" class="btn btn-primary" id="reg">Register</button>
        <img src="./gifs/Fidget-spinner.gif"  class="img-fluid" id="loader" style="display: none;" alt="">
      </div>
      </form>
    </div>
  </div>
</div>



<div class="container-fluid">
<?php
                if(isset($_SESSION['success']) && $_SESSION['success'] != ' '){
                    echo '<h2 class="bg-success text-light p-2 rounded-sm"> <i class="fa fa-bell"></i>'. $_SESSION['success']. ' </h2>';
                    unset($_SESSION['success']);
                } else if(isset($_SESSION['failed']) && $_SESSION['failed'] != ' '){
                    echo '<h2 class="bg-danger"> <i class="fa fa-bell"></i>  '. $_SESSION['failed']. ' </h2>';
                    unset($_SESSION['failed']);
                }
                ?>
        <!-- Data Example -->
        <?php  
                            if($admin_rank != NULL){
                            ?>                  
                          <form action="php/checkbox.php" method="POST">
                                                <button type="submit" class="mr-5 btn btn-danger" name="delete_multiple_data">
                                                    Delete Multiple Data
                                                </button>
                                            </form>
                                            <?php  }else{} ?>
        <div class="card shadow mb-4">
            <div class="card-header">
                <?php 
                $sql_rank = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
               $row_rank = mysqli_fetch_assoc($sql_rank);
               $admin_rank = $row_rank['admin_rank'];
                if($admin_rank == "main_admin"){  echo "You are the main admin"; ?>
                <h6 class="m-0 font-weight-bold text-primary">Admin Profile
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addadminprofile">
                                Add New Admin Profile
                            </button>
                </h6>
                <?php }else{ ?>
                    <h6 class="m-0 font-weight-bold text-primary">
                        You are a sub admin    
                </h6>
                    <?php } ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>                              
                                 <th>Admin Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Contact/Whastapp</th>
                                <th>Rank</th>
                                <th>Image</th>
                                <?php  
                            if($admin_rank != NULL){
                            ?>
                                <th>Delete</th>
                                <?php  }else{} ?> 
                            </tr>
                        </thead>
                        <tbody  id="output">
                        <?php
                            include "php/config.php";
                            $results_per_page = 2;
                            $sql_admin = "SELECT * FROM admintable WHERE NOT admin_id = {$_SESSION['admin_id']}";
                            $query_admin = mysqli_query($conn, $sql_admin);
                            $number_of_results = mysqli_num_rows($query_admin);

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
                                $sql_admin = "SELECT * FROM admintable WHERE NOT admin_id = {$_SESSION['admin_id']} LIMIT " . $this_page_first_result  .' , '.  $results_per_page;
                                $query_admin = mysqli_query($conn, $sql_admin);

                                for($page=1; $page<=$number_of_pages; $page++) {
                                    echo '<a href="register.php?page= ' . $page .  ' "  class="btn"> ' . $page . '</a> ';
                                }     
                                if(!isset($page_len)){
                                echo   $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> 1 of '. $number_of_pages .' </span>';
                                    }else{
                                        echo  $page_len;
                        
                                    }
                                ?>
                            <?php 
                            if(mysqli_num_rows($query_admin) > 0){

                                while($row_admin = mysqli_fetch_assoc($query_admin)){
                                    ?>
                                          <tr>
                                <td><?php echo $row_admin['admin_id']; ?> </td>
                                <td><?php echo $row_admin['FirstName']  ." ". $row_admin['LastName']  ?></td>
                                <td><?php echo $row_admin['Email']  ?></td>
                                <td><?php echo $row_admin['status']; ?></td>
                                <td><?php echo $row_admin['contact'] ."/". $row_admin['wContact'];; ?></td>
                                <td><?php if($row_admin['admin_rank'] == 'main_admin'){echo "Main Admin";}else{echo "Sub Admin";} ?></td>
                               <td> <img src="Uploads/<?php echo $row_admin['img']; ?>" class="rounded-circle" style="width: 50px; height: 50px" alt="">
                               <img src="./gifs/Fidget-spinner.gif"  class="img-fluid" id="loader" style="display: none;" alt="">
                            </td>
                            <td>
<?php if($admin_rank != NULL){  ?>
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">
                <form action="blog_seek.php" method="POST">
                <a href="delete.php?admin_id=<?php  echo $row_admin['unique_id'] ?>" class="btn btn-danger" >Delete</a>
            </form>
    </h6>
</div>
</td>
                               
<?php } ?>
                            <?php    
                        } 
                       
                    }else{
                        echo("No Admin apart from you was found");
                    }
    ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
   
    <?php
 include('includes/scripts.php');
 include('includes/footer.php');

?>

<script type="text/javascript">
    $(document).ready(function(){
        $("#search").focus(),
        $("#search").keypress(function(){
            $.ajax({
                type: 'POST',
                url: 'php/admin_search.php',
                data:{
                    adminName:  $("#search").val(),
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