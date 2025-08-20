<?php
 session_start();
include_once "php/config.php";

 if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
}


 include('includes/header.php');
 include('includes/navbar.php');

 $sql = "SELECT* FROM admintable WHERE admin_id = '{$_SESSION['admin_id']}'";
 $query_admin = mysqli_query($conn, $sql);

 if(mysqli_num_rows($query_admin) > 0){
     $row = mysqli_fetch_assoc($query_admin);
 }

?>


    
        <!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
<!-- Modal -->

<div class="modal fade" id="logout" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Do you want to logout?</h5>
      </div>
      <form action="logout.php" method="POST">
        <div class="modal-body">
        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#logout" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="logout" class="btn btn-primary">Logout</button>
      </div>
      </form>
    </div>
  </div>
</div>
            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
              
                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                     <!--   </li> -->

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li>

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
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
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
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-fw fa-tachometer-alt"></i>    
                        Dashboard</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-capitalize mb-1">
                                                Total Number of registered user</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">

                                                        <?php
                                                        include_once "php/config.php";
                                                        $sql = "SELECT id FROM register ORDER BY id";
                                                        $query = mysqli_query($conn, $sql);

                                                        $num_rows = mysqli_num_rows($query);

                                                        echo("<h2 class=''>$num_rows</h2>")
                                                        ?>
                                            </div>
                                            <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                            style="width: <?php  
                                                            if($num_rows > 100)
                                                            echo  $num_rows / 200;
                                                            else{ echo $num_rows;} ?>%" aria-valuenow="<?php  echo $num_rows ?>" aria-valuemin="0"
                                                            aria-valuemax="100" title="<?php  echo $num_rows ?>%"></div>
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                                    Total Number of blogs</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php
                                                        include_once "php/config.php";
                                                        $sql_blog = "SELECT blog_id FROM blog_posts ORDER BY blog_id";
                                                        $query_blog = mysqli_query($conn, $sql_blog);

                                                        $num_rows_blog = mysqli_num_rows($query_blog);

                                                        if($query_blog){
                                                            $row_blog = mysqli_fetch_assoc($query_blog);

                                                            $_SESSION['blog_id'] = $row_blog['blog_id'];
                                                        }

                                                        echo("<h2 class=''>$num_rows_blog</h2>");
                                                        ?>
                                                
                                            </div>
                                            <div class="col">
                                                    <div class="progress progress-sm mr-2" title="<?php  echo $num_rows_blog ?>%">
                                                        <div class="progress-bar bg-success" role="progressbar"
                                                            style="width: <?php  
                                                            if($num_rows_blog > 100)
                                                            echo  $num_rows_blog / 200;
                                                            else{ echo $num_rows_blog;} ?>%" aria-valuenow="<?php  echo $num_rows_blog ?>" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                        </div>
                                        
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Registered Admins
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                        <?php 
                                                            $sql_admin = "SELECT * FROM admintable";
                                                            $query_admin1 = mysqli_query($conn, $sql_admin);
    
                                                            $num_rows_admin = mysqli_num_rows($query_admin1);
                                                          echo("<h2 class=''>$num_rows_admin</h2>")
                                                           
                                                        ?>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="col">
                                                    <div class="progress progress-sm mr-2" title="<?php  echo $num_rows_admin ?>%">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: <?php  
                                                            if($num_rows_admin > 100)
                                                            echo  $num_rows_admin / 30;
                                                            else{ echo $num_rows_admin;} ?>%" aria-valuenow="<?php  echo $num_rows_admin ?>" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                        </div>
                                        
                                        <div class="col-auto">
                                            <i class="fas fa-user fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Report Requests</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">    <?php 
                                                            $sql_report = "SELECT * FROM reports";
                                                            $query_report = mysqli_query($conn, $sql_report);
    
                                                            $num_rows_report = mysqli_num_rows($query_report);
                                                          echo("<h2 class=''>$num_rows_report</h2>")
                                                           
                                                        ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->


  
    <?php
 include('includes/scripts.php');
 include('includes/footer.php');

?>

  



