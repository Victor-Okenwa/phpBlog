
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./images/PERISTERALOGO2.jpg" type="image/x-icon">

    <!-- Style CSS link -->
    <link rel="stylesheet" href="./css/all.css">

 <link rel="stylesheet" href="./css/owl.carousel.css">

 <!-- <link rel="stylesheet" href="./css/owl.carousel.min.css"> -->

<link rel="stylesheet" href="./css/owl.theme.default.css">

    <link rel="stylesheet" href="./css/boot4.css">

    <link rel="stylesheet" href="./css/index.css">
    <!-- Style CSS link -->
    <title>Peristera Technologies</title>

    </head>
<body>

<nav class="navbar navbar-expand-sm" style="width: 100%;">
        <a class="navbar-brand" href="nav_index.php"><img src="./images/PERISTERALOGO2.jpg" style="width: 60px;"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"><i class="fas fa-align-right"></i></span>
        </button>

        <div class="collapse navbar-collapse row-nav-grid" id="collapsibleNavbar">

                            <ul class="navbar-nav">
                                <li class="nav-item active">
                                    <a class="nav-link active " href="index.php" target="_self">Home</a>
                                </li>
                                <li class="nav-item drop-btn">
                                    <button class="btn">News <i class="fa fa-caret-down"></i></button>
                                    <div class="dropdown">
                                            <a href="#" class="drop-nav" target="_blank">Education</a>
                                            <a href="#" class="drop-nav">Science</a>
                                            <a href="fashion.php" class="drop-nav">Fashion</a>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Contact us</a>
                                </li>
                            </ul>

                            <div class="search">
                            <form  action="#" method="">
                                <input type="text" class="" placeholder="Search here">
                                <button class="btn nav-search"><i class="fas fa-search "></i></button>
                            </form>
                        </div>
    <!-- Profile -->
                        <div class="profile active">
                            <div class="profile-img"> <a href="#">
                                <?php
                                    if(isset($_SESSION['img']) !== '0'  && isset($_SESSION['status']) == "Active now"){ ?>
                            <img src="php/Upload/<?php echo $row['img'] ?>"  class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a> 
                                    <?php } elseif(isset($_SESSION['status']) == "Active now" && isset($_SESSION['img']) == '0'){ ?>
                                    <img src="./images/profile.png"  class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>
                                    <?php
                                    }else { 
                                        echo ('<img src="./images/profile.png"  class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>');
                                   } ?>
                            </div>
                            <span class="user text-center py-2">
                                <?php
                                        if(isset($_SESSION['status']) == "Active now") {
                                                echo $row['FirstName'];
                                    }else{
                                        echo "<span class='text-uppercase text-bold'> User</span>";
                                    }?>
                                                                    
                            <i class="fa fa-caret-down"></i></span>

                            <div class="dropdown">
                           <?php if(isset($_SESSION['status']) == "Active now"   && isset($_SESSION['img']) !== '0') {
                               echo ('<span type="btn" id="addProfile"> <button type="button" class="btn" data-toggle="modal" data-target="#addprofile"> Add Profile</button></span>');
                            }else if(isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) == '0'){
                                echo ('<span type="btn" id="addProfile"> <button type="button" class="btn"> Add Profile</button></span>');
                           }
                               ?>
                                <hr>

                                
    <!-- Modal -->
<div class="modal fade" id="addprofile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> Change you profile </h5>
        <button type="button" class="btn btn-close" data-toggle="modal" data-target="#addprofile" data-bs-dismiss="modal" aria-label="Close"> <i class="fa fa-times"></i> </button>
      </div>
      <form action="php/profile.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body d-flex justify-content-space-between">
        <div class="image_input mr-5">
                    <input type="file" name="image" id="image">
                </div>
        <?php
        if(isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) !== '0'){ ?>
            <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#deleteprofile">
                <i class="fa fa-trash text-light"></i>
            </button>
            <?php }  ?>

            </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#addprofile" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="Upload_image" class="btn btn-primary text-light" id="delete">Upload</button>
      </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteprofile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn btn-close" data-toggle="modal" data-target="#deleteprofile" data-bs-dismiss="modal" aria-label="Close"> <i class="fa fa-times"></i> </button>
      </div>
      <form action="php/profile.php" method="POST">
        <div class="modal-body">
            <h4> <i class="fa fa-bell"></i> Do you want to delete your profile?</h4>
            </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#deleteprofile" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="deleteProfile" class="btn btn-primary" id="delete">Delete Profile</button>
      </div>
      </form>
    </div>
  </div>
</div>
                            <span class="mt-2">
                            <?php
                                        if(isset($_SESSION['status']) == "Active now") { 
                                            ?>
                                                <a href="logout.php">Logout</a> 
                                    <?php
                                    }else{
                                        echo ('<a href="login.php">Login</a>');
                                        } ?>
                            </span>
                            </div>
                        </div>
    <!-- Socials -->
                        <div class="social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-telegram"></i></a>
                        </div>

               
        </div>
    </nav>

    <br>

    <br>

    <br>
    <div id="sticky-activator"></div>

    <!-- script jquery -->

<script src="./js/jquery3.4.1.min.js"></script>

<!-- <script src="./js/jquery.min.js"></script> -->


<!-- Owl Carousel -->
    <script src="./js/owl.carousel.min.js"></script>


<!-- script bootstrap -->
<script src="./js/bootstrap4.js"></script>

<!-- custom script  -->



<script>
    
$(document).ready(function(){
    let navbar = $('.navbar');

$(window).scroll(function(){

    let oTop = $('#sticky-activator').offset().top - window.innerHeight;
    if ($(window).scrollTop()>oTop) {
        navbar.addClass("sticky");
    }else{
        navbar.removeClass("sticky");
    }
});
    $('#Upload').click(function(){
        $.ajax({
            type: 'POST',
            url: 'php/profile.php',
            data:{
                form: $('#form').val()
        },
        beforeSend:function(){
            $('#loader').show();
        },
        success:function(data){
            $('#Upload').html(data);
            $('#loader').hide();
            $('#Upload').show();
        },
    });
    });

    const responsive = {
    0:{
        items: 1        
    },
    320:{
        items: 1
    },
    560:{
        items: 2
    },
    960:{
        items: 3
    }
}

$('.owl-carousel').owlCarousel({
    loop: true,
    autoplay: true,
    autoplayTimeout: 7000,
    dots: false,
    nav: true,
    navText: [$('.owl-navigation .owl-nav-prev'), $('.owl-navigation .owl-nav-next')],
    responsive: responsive
});

    $(' footer .move-up span').click(function(){
    $('html, body').animate({
        scrollTop: 0,
    }, 1000)
    })
});

       // add active class in selected list item
       let list = document.querySelectorAll('.nav-link');
        for (let i = 0; i < list.length; i++) {
            list[i].onclick = function () {
                let j = 0;
                while (j < list.length) {
                    list[j++].className = 'nav-link';
                }
                list[i].className = 'nav-link active';
            }
        }

        let dropNav = document.querySelectorAll('.drop-nav');
        for (let e = 0; e < dropNav.length; e++) {
            dropNav[e].onclick = function () {
                let j = 0;
                while (j < dropNav.length) {
                    dropNav[j++].className = 'drop-nav';
                }
                dropNav[e].className = 'drop-nav active';
            }
        }


/** active nav menu */

var searchBtn = document.querySelector('.search form button');
var searchIcon = document.querySelector('.search button i');
var searchBar = document.querySelector('.search input');

searchBtn.onclick = ()=>{
    searchBar.classList.toggle("active");
    searchBar.value = "";
    searchBar.focus();
    // searchBtn.classList.toggle('active');
    searchIcon.classList.toggle("active");
}


//  for profile display

// const addProfile = document.querySelector('#addProfile button');
// const profileCancel = document.getElementById('profileCancel');
// const profileSection = document.querySelector('.profile_section');

// addProfile.onclick = ()=>{
//     profileSection.classList.add('active');
//     console.log('Clicked');
// }
// profileCancel.onclick = ()=>{
//     profileSection.classList.remove('active');
//     console.log('Clicked');
// }


</script>
<!-- <script src="./js/index.js"></script> -->
<script src="./js/blog_call.js"></script>