<?php

session_start();

include_once "php/config.php";
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.php");
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
<!-- Sidebar Toggle (Topbar) -->
<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
</button>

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


<div class="create-blog mt-4 mb-5 px-5" style="width: 100%; height: 100%">

<?php
  if(isset($_SESSION['success']) && $_SESSION['success'] != ' '){
    echo '<h2 class="bg-success text-light p-2"> '. $_SESSION['success']. ' </h2>';
    unset($_SESSION['success']);
}
if(isset($_SESSION['failed']) && $_SESSION['failed'] != ' '){
    echo '<h2 class="bg-danger"> <i class="fa fa-bell"></i>  '. $_SESSION['failed']. ' </h2>';
    unset($_SESSION['failed']);
}
?>

<header>Those with Dark background are required</header>

<form action="php/blog_create.php" class="form" method="POST" enctype="multipart/form-data">
    <div class="field  d-flex flex-column mt-5">
        <label>Blog Title</label>
        <textarea  class="bg-dark text-light rounded-sm" name="blogTitle" cols="20" rows="2" style="resize: none; font-size: 30px" placeholder="Blog Title" required></textarea>
    </div>

    <div class="field  d-flex flex-column mt-5  my-5 border bg-dark">
        <label>Blog Content</label>
        <textarea  id="editor"  class="bg-dark text-light rounded-sm" name="Blog_content"  style="font-size: 20px" required></textarea>
    </div>

    <div class="field  d-flex flex-column mt-3" title="if you want it to appear in the carousel insert Special">
        <label>Blog Type [Add "Special" to appear in slider else leave it as None]</label>
     <select class="bg-dark text-light rounded-sm" name="Blog_type" required>
            <option value="None">None</option>
            <option value="Special">Special</option>
        </select>
    </div>


    <div class="field  d-flex flex-column mt-3" title="Education, News, Fashion, Science">
        <label>Blog Category [Education, News, Fashion,or Science ]</label>
        <select class="bg-dark text-light rounded-sm" name="Blog_category" required>
            <option value="Fashion">--- Select a category ------</option>
            <option value="Fashion">Fashion</option>
            <option value="Science">Science</option>
            <option value="Education">Education</option>
            <option value="News">News</option>
        </select>
    </div>

    <div class="field mt-3">
        <label class="fa-1x"> Would you like to allow commenting </label><br>
        <input type="checkbox" name="allow" class="checker" value="0" id="" onclick="toggle(this)" checked> &nbsp; <span class="text">Yes</span> &nbsp;&nbsp;&nbsp;
        <input type="number" value="0" class="altVal" name="altVal" hidden>   
    </div>

    <div class="field  d-flex flex-column mt-5">
        <label>Blog Image</label>
        <input type="file" name="image" class="bg-dark text-light rounded-sm" required>
    </div>

    <button type="submit" class="mt-5 btn bg-dark py-2 px-4 text-light tex-uppercase" name="create_blog">Create Blog</button>
</form>
</div>


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

<script src="./ckeditor4/ckeditor.js"></script>

<script>

    let check = document.getElementById("checker");


    $(document).ready(function(){
        $(".checker").click( function(){
            var checker = $(".checker");
            var altVal = $(".altVal");
            var text = $(".text");

            if(checker.val() == 1){
                checker.val("0");
                altVal.val('0')
            }else{
                checker.val("1")
                altVal.val('1')
            }

            if(checker.val() == 1){
                text.text('No')
            }else{
                text.text('Yes')
            }

        })
    
    })


  CKEDITOR.replace("editor", {
  });
</script>

</body>
</html>