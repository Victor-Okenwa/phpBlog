   <?php
    $sql = "SELECT* FROM admintable WHERE admin_id = '{$_SESSION['admin_id']}'";
    $query_admin = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($query_admin);


    $admin_rank = $row['admin_rank'];
    ?>

   <!-- Sidebar -->
   <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

       <!-- Sidebar - Brand -->
       <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
           <div class="sidebar-brand-icon rotate-n-15">
               <i class="fas fa-laugh-wink"></i>
           </div>
           <div class="sidebar-brand-text mx-3">Admin Panel</div>
       </a>

       <!-- Divider -->
       <hr class="sidebar-divider my-0">

       <!-- Nav Item - Dashboard -->
       <li class="nav-item">
           <a class="nav-link" href="index.php">
               <i class="fas fa-fw fa-home"></i>
               <span>Home</span></a>
       </li>

       <!-- Divider -->
       <hr class="sidebar-divider">

       <!-- Heading -->
       <div class="sidebar-heading">
           Interface & entries
       </div>

       <!-- Nav Item - Pages Collapse Menu -->
       <li class="nav-item">
           <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers" aria-expanded="true" aria-controls="collapseUsers">
               <i class="fas fa-users"></i>
               <span>Users and details</span>
           </a>

           <div id="collapseUsers" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                   <a class="collapse-item" href="users.php">Registered Users</a>
                   <a class="collapse-item" href="reports.php">Comment Reports</a>
               </div>
           </div>
       </li>

       <!-- Nav Item - Utilities Collapse Menu -->
       <li class="nav-item">
           <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities">
               <i class="fas fa-fw fa-wrench"></i>
               <span>Blog Entries</span>
           </a>
           <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                   <a class="collapse-item" href="create.php">Create a Blog</a>
                   <a class="collapse-item" href="allblog.php">All Blogs</a>
                   <a class="collapse-item" href="archived_posts.php">Archives</a>
               </div>
           </div>
       </li>



       <!-- Divider -->
       <hr class="sidebar-divider">

       <!-- Heading -->
       <div class="sidebar-heading">
           Admin Side
       </div>

       <!-- Nav Item - Pages Collapse Menu -->
       <li class="nav-item">
           <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
               <i class="fas fa-fw fa-user-circle"></i>
               <span>Admin details</span>
           </a>
           <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                   <a class="collapse-item" href="register.php">Admin/Register</a>
                   <a class="collapse-item" href="forgotten.php">Forgot Password</a>
                   <div class="collapse-divider"></div>
                   <a class="collapse-item" href="profile.php">Update Profile</a>
               </div>
           </div>
       </li>

       <!-- Nav Item - Charts -->
       <li class="nav-item">
           <a class="nav-link" href="../index.php">
               <i class="fas fa-arrow-left"></i>
               <span>Back to Home page</span></a>
       </li>
       <div class="topbar-divider d-none d-sm-block"></div>
       <hr class="sidebar-divider my-0 bg-light">
       <!-- Nav Item - User Information -->
       <li class="nav-item dropdown no-arrow">
           <em class="nav-link  bg-gradient-primary outline-none">
               <span class="mr-2 d-none d-lg-inline text-gray-400 small"><?php echo $row['FirstName'] . " " . $row['LastName']  ?> <br> You are active</span>
           </em>
           <!-- Dropdown - User Information -->
       </li>
       <!-- Divider -->
       <hr class="sidebar-divider d-none d-md-block">

       <!-- Sidebar Toggler (Sidebar) -->
       <div class="text-center d-none d-md-inline">
           <button class="rounded-circle border-0" id="sidebarToggle"></button>
       </div>
   </ul>
   <!-- End of Sidebar -->

   <!-- Scroll to Top Button-->
   <a class="scroll-to-top rounded" href="#page-top">
       <i class="fas fa-angle-up"></i>
   </a>

   <!-- Logout Modal-->
   <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog" role="document">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                   <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                       <span aria-hidden="true">×</span>
                   </button>
               </div>
               <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
               <form action="php/logout.php" method="POST">
                   <div class="modal-footer">
                       <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                       <button type="submit" class="btn btn-primary" name="logout">Logout<button>
                   </div>
               </form>
           </div>
       </div>
   </div>