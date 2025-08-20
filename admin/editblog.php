<?php

session_start();

include_once "php/config.php";
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
}
        $sql_blog= "SELECT * FROM blog_posts WHERE blog_id =  {$_SESSION['blog_seek_id']} ";
        $query_blog= mysqli_query($conn, $sql_blog);
        $row_blog = mysqli_fetch_assoc($query_blog);

include 'includes/header.php';
include_once "includes/navbar.php";
?>
<div class="">
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
<!-- Sidebar Toggle (Topbar) -->
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
</button>


<div class="ml-5"></div>
<div class="btn btn-dark p-2"><a href="./allblog.php" class="text-light"> <i class="fa fa-arrow-left text-hover"></i> Go Back</a></div>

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

<?php
 if(isset($_SESSION['success']) && $_SESSION['success'] != ' '){
    echo '<h2 class="bg-success text-light p-2"> '. $_SESSION['success']. ' </h2>';
    unset($_SESSION['success']);
}
if(isset($_SESSION['failed']) && $_SESSION['failed'] != ' '){
    echo '<h2 class="bg-danger text-light p-2"> '. $_SESSION['failed']. ' </h2>';
    unset($_SESSION['failed']);
}
?>
<div class="create-blog mt-4 mb-5 px-5" style="width: 100%; height: 100%">


<form action="php/blog_edit.php" class="form" method="POST" enctype="multipart/form-data">

<input type="number" hidden name="edit_id" value="<?php  echo $row_blog['blog_id'] ?>">

    <div class="field  d-flex flex-column mt-5">
        <label>Blog Title</label>
        <textarea  class="bg-dark text-light rounded-sm" name="blogTitle" cols="20" rows="2" style="resize: none; font-size: 30px" required><?php  echo $row_blog['blog_title'] ?></textarea>
    </div>

    <div class="field  d-flex flex-column mt-5  my-5 border">
        <label>Blog Content</label>
        <textarea id="editor" class="bg-dark text-light rounded-sm" name="Blog_content" style="font-size: 20px" required><?php  echo $row_blog['blog_content'] ?></textarea>
    </div>

    <div class="field  d-flex flex-column mt-3" title="if you want it to appear in the carousel insert Special">
        <label>Blog Type [Leave empty if not wanted in carousel]</label>
     <select class="bg-dark text-light rounded-sm" name="Blog_type" required>
            <option value="<?php  echo $row_blog['blog_type'] ?>"> <?php  echo $row_blog['blog_type'] ?> </option>
            <option value="None"> None </option>
            <option value="Fashion">Special</option>
        </select>
    </div>

    <div class="field  d-flex flex-column mt-3" title="Education, News, Fashion, Science">
        <label>Blog Category</label>
        <select class="bg-dark text-light rounded-sm" name="Blog_category" required>
            <option value="<?php  echo $row_blog['blog_category'] ?>" ><?php  echo $row_blog['blog_category'] ?></option>
            <option value="Fashion">--- Select a new category ------</option>
            <option value="Fashion">Fashion</option>
            <option value="Science">Science</option>
            <option value="Education">Education</option>
            <option value="News">News</option>
        </select>
    </div>

    <div class="field  d-flex flex-column mt-5">
        <label>Blog Image</label>
        <img src="./php/blog/<?php echo $row_blog['blog_img'] ?>" width="80px" height="80px"  class="rounded-sm" alt="">
        <input type="file" name="image" class="bg-dark text-light rounded-sm">
        <input type="hidden" name="old_image" value="<?php echo $row_blog['blog_img'] ?>" >
    </div>


    <button type="submit" class="mt-5 btn bg-dark py-2 px-4 text-light tex-uppercase" name="update_blog">Update Blog</button>
</form>
</div>

<script src="./js/jquery.3.5.1.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <script src="./js/popper1.160.min.js"></script>
 <script src="./js/boostrap4.4.min.js"></script>


<script src="./ckeditor4/ckeditor.js"></script>

      <script>
        CKEDITOR.replace("editor", {
            fileBrowserUploadUrl: "php/blog_create",
        });
    </script>

</body>
</html>