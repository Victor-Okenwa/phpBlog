<?php

session_start();
include_once "php/config.php";

 if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
}

 include('includes/header.php');
 include('includes/navbar.php');

 $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");

 $row = mysqli_fetch_array($sql_admin);
?>
<div class="container-fluid ">
        <!-- Data Example -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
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

<div class="container">
<form action="php/profile_update.php" method="POST" enctype="multipart/form-data" id="registerForm">
        <div class="modal-body">
            <!-- <div class="error-txt bg-danger py-2 px-2 text-light text-center"></div> -->
              <div class="form-group">
                <label>Username</label>
                    <input type="text" name="firstname" class="form-control w-50" placeholder="Enter New  First Name"  value="<?php   echo $row['FirstName']  ?>" required>
                    <input type="text" name="lastname" class="form-control  w-50" placeholder="Enter New Surname" value="<?php   echo $row['LastName']  ?>" required>
            </div>

              <div class="form-group">
                <label>Contact</label>
                    <input type="number" name="contact" class="form-control w-50" placeholder="Enter New Phone contact"  value="<?php   echo $row['contact']  ?>" required>            </div>

            <div class="form-group">
                <label>Whatsapp Contact</label>
                <input type="number" name="wContact" class="form-control w-50" placeholder="Enter New Whatsapp contact"  value="<?php   echo $row['wContact']  ?>" required>
            </div>
            <!-- <div class="form-group">
                <label>Email</label>
                    <input type="text" name="email" class="form-control  w-50" placeholder="Enter Email" value="<?php echo $row['Email'] ?>" required>
            </div> -->
            <div class="form-group">
                <img src="Uploads/<?php echo $row['img'] ?>" alt=""> <br>
                <input type="hidden" value="<?php   echo $row['img'] ?>" name="current_img">
                    <input type="file" name="image">
            </div>

            <button class="btn btn-primary" type="submit" name="updateProfile">Update Profile</button>
        </div>
      </form>
</div>

<?php
 include('includes/scripts.php');
 include('includes/footer.php');
?>
