<?php
    session_start();
    include_once "./php/config.php";

    if(isset($_SESSION['status']) == "Active now") {
        $sql = mysqli_query($conn, "SELECT* FROM register WHERE id = '{$_SESSION['id']}'");
        if(mysqli_num_rows($sql) > 0 ){
            $row = mysqli_fetch_assoc($sql);
            $_SESSION['img'] = $row['img'];
        } 

     
    }elseif(isset($_SESSION['admin_id'])){
        $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = '{$_SESSION['admin_id']}'");
        if(mysqli_num_rows($sql_admin) > 0 ){
            $row = mysqli_fetch_assoc($sql_admin);
            }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="shortcut icon" href="./images/PERISTERALOGO2.jpg" type="image/x-icon">

    <!-- Style CSS link -->
    <link rel="stylesheet" href="./css/all.css">

    <link rel="stylesheet" href="./css/owl.carousel.min.css" />

    <link rel="stylesheet" href="./css/owl.theme.default.css" />

    <link rel="stylesheet" href="./css/boot4.css" />

    <link rel="stylesheet" href="./css/index.css" />

    <link rel="stylesheet" href="./css/aos.css">

    <link rel="stylesheet" href="./css/contactPage.css" />

    <style>
        #comment-message {
            margin-left: 20px;
            color: #189a18;
            display: none;
        }

        .rotate {
            transform: rotate(90deg);
        }
    </style>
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
                <li class="nav-item">
                    <a class="nav-link " href="index.php" target="_self">Home</a>
                </li>
                <li class="nav-item drop-btn">
                    <button class="btn" href="services.php" target="_self">News <i
                            class="fa fa-caret-down"></i></button>
                    <div class="dropdown">
                        <a href="education.php" class="drop-nav">Education</a>
                        <a href="science.php" class="drop-nav">Science</a>
                        <a href="fashion.php" class="drop-nav">Fashion</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="contact.php">Contact us</a>
                </li>
            </ul>

            <div class="search">
                <a href="search.php" class="btn btn-primary btn-hover nav-search" target="_blank"><i
                        class="fas fa-search "></i></a>
                <!-- <img src="./gifs/Fidget-spinner.gif"  width="40" height="40" style="opacity: .5" alt=""> -->
            </div>
            <!-- Profile -->
            <div class="profile active">
                <div class="profile-img"> <a href="#">
                        <?php
                                    if(isset($_SESSION['img']) !== '0'  && isset($_SESSION['status']) == "Active now"){ ?>
                        <img src="php/Upload/<?php echo $row['img'] ?>" class="img-fluid rounded-circle"
                            style=" height: 40px;" alt="">
                    </a>
                    <?php }elseif(isset($_SESSION['admin_id'])){ ?>
                    <img src="./admin/Uploads/<?php echo $row['img'] ?>" class="img-fluid rounded-circle"
                        style=" height: 40px; width: 40px" alt=""></a>
                    <?php } elseif(isset($_SESSION['status']) == "Active now" && isset($_SESSION['img']) == '0'){ ?>
                    <img src="./images/profile.png" class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>
                    <?php
                                    }else { 
                                        echo ('<img src="./images/profile.png"  class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>');
                                   } ?>
                </div>
                <span class="user text-center py-2">
                    <?php
                                        if(isset($_SESSION['status']) == "Active now") {
                                                echo $row['FirstName'];
                                        }elseif(isset($_SESSION['admin_id'])) {
                                                echo $row['FirstName'];
                                    }else{
                                        echo "<span class='text-uppercase text-bold'> User</span>";
                                    }?>

                    <i class="fa fa-caret-down"></i>
                </span>

                <div class="dropdown">
                    <?php if(isset($_SESSION['status']) == "Active now"   && isset($_SESSION['img']) !== '0') {
                               echo ('<span type="btn" id="addProfile"> <button type="button" class="btn" data-toggle="modal" data-target="#addprofile"> Add Profile</button></span>');
                            }else if(isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) == '0'){
                                echo ('<span type="btn" id="addProfile"> <button type="button" class="btn"> Add Profile</button></span>');
                           }else if(isset($_SESSION['admin_id'])){
                                echo ('<span type="btn"> <a href="admin/index.php">Admin panel</a></span>');
                           }
                               ?>
                    <hr>


                    <!-- Modal -->
                    <div class="modal fade" id="addprofile" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"> Change you profile </h5>
                                    <button type="button" class="btn btn-close" data-toggle="modal"
                                        data-target="#addprofile" data-bs-dismiss="modal" aria-label="Close"> <i
                                            class="fa fa-times"></i> </button>
                                </div>

                                <form action="php/profile.php" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body d-flex justify-content-space-between">
                                        <div class="image_input mr-5">
                                            <input type="file" name="image" id="image">
                                        </div>
                                        <?php
        if(isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) !== '0'){ ?>
                                        <button type="button" class="btn btn-primary text-light" data-toggle="modal"
                                            data-target="#deleteprofile">
                                            <i class="fa fa-trash text-light"></i>
                                        </button>
                                        <?php }  ?>
                                        <input type="text" name="pre_img" hidden value="<?php echo $row['img'] ?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary text-light" data-toggle="modal"
                                            data-target="#addprofile" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" name="Upload_image" class="btn btn-primary text-light"
                                            id="delete">Upload</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="deleteprofile" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                    <button type="button" class="btn btn-close" data-toggle="modal"
                                        data-target="#deleteprofile" data-bs-dismiss="modal" aria-label="Close"> <i
                                            class="fa fa-times"></i> </button>
                                </div>
                                <form action="php/profile.php" method="POST">
                                    <div class="modal-body">
                                        <h4> <i class="fa fa-bell"></i> Do you want to delete your profile?</h4>
                                        <input type="text" name="pre_img" hidden value="<?php echo $row['img'] ?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-toggle="modal"
                                            data-target="#deleteprofile" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" name="deleteProfile" class="btn btn-primary"
                                            id="delete">Delete Profile</button>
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
                }elseif(isset($_SESSION['admin_id']) == "Active now") { 
                    echo "<span class='text-primary'><i class='fa fa-user'></i> You are an admin</span>";
                    ?>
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

    <!--==============x=====  Navbar ==========x===========  -->


    <!--===============-=====  Contacts ======================  -->
    <main class="main-area">

        <div class="admin-cont container mb-5" align="center">
            <h2 class="text-uppercase">Contact the admin</h2>
            <p>If you have a problem or you have a complaint</p>
        </div>
        <div class="admins container d-flex  flex-wrap">

            <?php
            $query_admin = $conn->query('SELECT * FROM admintable');

            if(mysqli_num_rows($query_admin) > 0){
                while($fetch = mysqli_fetch_assoc($query_admin)){

        ?>
            <div class="card col-md-12" data-aos="fade-in" data-aos-duration="500" style="overflow-x: hidden;">
                <div class="card-head">
                    <div class="card-img" data-aos="slide-right" data-aos-delay="200">
                        <img src="./admin/Uploads/<?php echo $fetch['img'] ?>" class="img-" alt="">
                    </div>
                    <div class="name">
                        <h3>
                            <?php  echo $fetch['LastName'] ." ". $fetch['FirstName'] ?>
                        </h3>
                    </div>
                </div>
                <p>Admin Rank: <span>
                        <?php 
                        if($fetch['admin_rank'] == "main_admin"){
                            echo "Main Admin";
                        }else{
                            echo "Sub Admin";
                        }
                    ?>
                    </span></p>

                <div class="phone-book">
                    <span><i class="fa fa-mobile-alt"></i>
                        <?php echo $fetch['contact'] ?>
                    </span>
                    <span><i class="fab fa-whatsapp"></i>
                        <?php echo $fetch['wContact'] ?>
                    </span>
                    <span><i class="fa fa-envelope"></i>
                        <?php echo $fetch['Email'] ?>
                    </span>
                </div>
            </div>

            <?php

                }
           }else{
               echo "<h2> NO Admin Found</h2>";
           }
            ?>

        </div>

        <div class="hot container text-center">
            <h2 class="fa-3x">CONTACT OUR GENERAL HOTLINE OR EMAIL US AT</h2>

            <div class="hotlines">
                <span><i class="fa fa-mobile-alt"></i> +2346587974289</span>
                <span><i class="fab fa-whatsapp"></i> +234658797567</span>
                <span><i class="fa fa-envelope"></i>bloggerreal@yahoo.com</span>
            </div>

            <h4 class="text-center">Visit Our and follow our social media handles</h4>
            <div class="follow">
                <span><a href="#"><i class="fab fa-facebook"></i></a></span>
                <span><a href="#"><i class="fab fa-twitter"></i></a></span>
                <span><a href="#"><i class="fab fa-linkedin"></i></a></span>
                <span><a href="#"><i class="fab fa-instagram"></i></a></span>
            </div>
        </div>
    </main>


    <!--===================  Contacts =====================  -->


    <!--===================  Footer =====================  -->

    <footer class="footer">
        <div class="container">
            <div class="about-us">
                <h2>About us</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum temporibus nihil illo expedita quia.
                    Harum, sunt sit. Reiciendis, doloremque voluptatem.</p>
            </div>
            <div class="newsletter">
                <h2>Newsletter</h2>
                <p>Stay updated with our latest</p>
                <div class="form-element">
                    <input type="text" placeholder="Email"><span>
                        <button class="btn"><i class="fas fa-chevron-right"></i></button>
                    </span>
                </div>
            </div>
            <div class="links" data-aos="fade-right">
                <h2>Quick Links</h2>
                <ul>
                    <a href="index.php">
                        <i class="fas fa-caret-right"></i>
                        <li>Home</li>
                    </a>
                    <a href="./contact.php">
                        <i class="fas fa-caret-right"></i>
                        <li>Contact us</li>
                    </a>
                    <a href="education.php">
                        <i class="fas fa-caret-right"></i>
                        <li>Education</li>
                    </a>
                    <a href="education.php">
                        <i class="fas fa-caret-right"></i>
                        <li>Fashion</li>
                    </a>
                    <a href="science.php">
                        <i class="fas fa-caret-right"></i>
                        <li>Science</li>
                    </a>
                </ul>
            </div>
            <div class="follow" data-aos="fade-left">
                <h2>Contact us</h2>
                <p>Let us be social</p>
                <div class="contacts">
                    <span class="text-light"> <i class="fa fa-phone-square"></i> +23463278784</span>
                    <span class="text-light"> <i class="fa fa-map-marker-alt"></i>8 Hq Road, +++++ Street</span>
                </div>
            </div>
        </div>

        <div class="rights">
            <h4 class="text-gray">
                Copyright &copy;
                <?php  echo date('Y'); ?> All rights reserved | made by <a href="#">Peristera Technologies</a>
            </h4>
        </div>

        <div class="move-up">
            <span><i class="fas fa-chevron-up fa-2x"></i></span>
        </div>
    </footer>



</body>
<script src="./js/jquery-3.2.1.min.js"></script>

<script src="./js/aos.js"></script>
<script src="./js/bootstrap4.js"></script>

<script src="./js/owl.carousel.min.js"></script>




<script>

AOS.init({
        offset: 400,
        duration: 1000,
    });

    $(document).ready(function () {

        const responsive = {
            0: {
                items: 1
            },
            320: {
                items: 1
            },
            560: {
                items: 2
            },
            960: {
                items: 3
            }
        }

        $('.main-area .admins .owl-carousel').owlCarousel({
            loop: true,
            autoplay: true,
            dots: true,
            nav: true,
            responsive: responsive
        });

    });
</script>

</html>