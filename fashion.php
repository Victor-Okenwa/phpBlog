    <?php
    #FASHION SEGMENT PAGE 

    session_start();
    include_once "./php/config.php";

    if (isset($_SESSION['status']) == "Active now") {


        $sql = mysqli_query($conn, "SELECT* FROM register WHERE id = '{$_SESSION['id']}'");
        if (mysqli_num_rows($sql) > 0) {
            $row = mysqli_fetch_assoc($sql);
            $_SESSION['img'] = $row['img'];
        }  ?>
    <?php
    } elseif (isset($_SESSION['admin_id'])) {
        $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = '{$_SESSION['admin_id']}'");
        if (mysqli_num_rows($sql_admin) > 0) {
            $row_admin = mysqli_fetch_assoc($sql_admin);
        }
    } else {
    ?>
        <div class="please alert alert-danger fixed-bottom text-dark" style="width: 100%; bottom: 0" role="alert">
            Please <a href="login.php"> signin</a> for better features <button class="btn pleasebtn"><i class="fa fa-times bg-dark text-light py-2 px-3"></i></button>
        </div>

        <script type="text/javascript">
            const please = document.querySelector('.please');
            const pleaseBtn = document.querySelector('.pleasebtn i');

            pleaseBtn.onclick = () => {
                please.style.display = "none";
                console.log("Clicked")
            }
        </script>
    <?php } ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="shortcut icon" href="./images/PERISTERALOGO2.jpg" type="image/x-icon" />


        <!-- Style CSS link -->
        <link rel="stylesheet" href="./css/all.css" />

        <link rel="stylesheet" href="./css/owl.carousel.min.css" />

        <link rel="stylesheet" href="./css/owl.theme.default.css" />

        <link rel="stylesheet" href="./css/boot4.css" />

        <link rel="stylesheet" href="./css/aos.css" />


        <link rel="stylesheet" href="./css/index.css" />
        <!-- Style CSS link -->
        <title>Peristera Technologies</title>


    </head>

    <body>

        <!--====================  Navbar ======================  -->
        <nav class="navbar navbar-expand-sm" style="width: 100%;">
            <a class="navbar-brand" href="nav_index.php"><img src="./images/PERISTERALOGO2.jpg" style="width: 60px;"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"><i class="fas fa-align-right"></i></span>
            </button>

            <div class="collapse navbar-collapse row-nav-grid" id="collapsibleNavbar">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php" target="_self">Home</a>
                    </li>
                    <li class="nav-item drop-btn">
                        <button class="btn" href="services.php" target="_self">News <i class="fa fa-caret-down"></i></button>
                        <div class="dropdown">
                            <a href="education.php" class="drop-nav">Education</a>
                            <a href="science.php" class="drop-nav">Science</a>
                            <a href="fashion.php" class="drop-nav active">Fashion</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact us</a>
                    </li>
                </ul>

                <div class="search">
                    <a href="search.php" class="btn btn-primary btn-hover nav-search" target="_blank"><i class="fas fa-search "></i></a>
                    <!-- <img src="./gifs/Fidget-spinner.gif"  width="40" height="40" style="opacity: .5" alt=""> -->
                </div>
                <!-- Profile -->
                <div class="profile active">
                    <div class="profile-img"> <a href="#">
                            <?php
                            if (isset($_SESSION['img']) !== '0'  && isset($_SESSION['status']) == "Active now") { ?>
                                <img src="php/Upload/<?php echo $row['img'] ?>" class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>
                    <?php } elseif (isset($_SESSION['admin_id'])) { ?>
                        <img src="./admin/Uploads/<?php echo $row_admin['img'] ?>" class="img-fluid rounded-circle" style=" height: 40px; width: 40px" alt=""></a>
                    <?php } elseif (isset($_SESSION['status']) == "Active now" && isset($_SESSION['img']) == '0') { ?>
                        <img src="./images/profile.png" class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>
                    <?php
                            } else {
                                echo ('<img src="./images/profile.png"  class="img-fluid rounded-circle" style=" height: 40px;" alt=""></a>');
                            } ?>
                    </div>
                    <span class="user text-center py-2">
                        <?php
                        if (isset($_SESSION['status']) == "Active now") {
                            echo $row['FirstName'];
                        } elseif (isset($_SESSION['admin_id'])) {
                            echo $row_admin['FirstName'];
                        } else {
                            echo "<span class='text-uppercase text-bold'> User</span>";
                        } ?>

                        <i class="fa fa-caret-down"></i></span>

                    <div class="dropdown">
                        <?php if (isset($_SESSION['status']) == "Active now"   && isset($_SESSION['img']) !== '0') {
                            echo ('<span type="btn" id="addProfile"> <button type="button" class="btn" data-toggle="modal" data-target="#addprofile"> Add Profile</button></span>');
                        } else if (isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) == '0') {
                            echo ('<span type="btn" id="addProfile"> <button type="button" class="btn"> Add Profile</button></span>');
                        } else if (isset($_SESSION['admin_id'])) {
                            echo ('<span type="btn"> <a href="admin/index.php">Admin panel</a></span>');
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
                                            if (isset($_SESSION['status']) == "Active now"  && isset($_SESSION['img']) !== '0') { ?>
                                                <button type="button" class="btn btn-primary text-light" data-toggle="modal" data-target="#deleteprofile">
                                                    <i class="fa fa-trash text-light"></i>
                                                </button>
                                            <?php }  ?>
                                            <input type="text" name="pre_img" hidden value="<?php echo $row['img'] ?>">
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
                            if (isset($_SESSION['status']) == "Active now") {
                            ?>
                                <a href="logout.php">Logout</a>
                            <?php
                            } elseif (isset($_SESSION['admin_id']) == "Active now") {
                                echo "<span class='text-primary'><i class='fa fa-user'></i> You are an admin</span>";
                            ?>
                            <?php
                            } else {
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

        <!--====================  Main site section ==================  -->

        <main>

            <!--==================== Blog carousel ==================  -->

            <section class="Carousel" style="overflow: hidden;" data-aos="fade-left" data-aos-easing="ease-out-cubic" data-aos-duration="500">
                <?php
                if (isset($_SESSION['img_success']) && $_SESSION['img_success'] != ' ') {
                    echo '<h2 class="bg-success mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['img_success'] . ' </h2>';
                    unset($_SESSION['img_success']);
                } else if (isset($_SESSION['img_failed']) && $_SESSION['img_failed'] != ' ') {
                    echo '<h2 class="bg-danger mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['img_failed'] . ' </h2>';
                    unset($_SESSION['img_failed']);
                }


                ?>

                <div class="owl-carousel owl-theme blog-post">

                    <?php
                    $sql_slide = "SELECT*  FROM blog_posts WHERE blog_type = 'Special'  ORDER BY blog_id desc LIMIT 10";
                    $carousel_call = mysqli_query($conn, $sql_slide);

                    if (mysqli_num_rows($carousel_call) > 0) {
                        while ($row2 = mysqli_fetch_array($carousel_call)) {
                            $blog_id = $row2['blog_id'];
                            $num_comments = mysqli_query($conn, "SELECT * FROM comments WHERE blog_id = $blog_id ");
                            $comment_count = mysqli_num_rows($num_comments);

                            $comments = '';

                            if ($comment_count == 1) {
                                $comments .= $comment_count . " ";
                            } else {
                                $comments .= $comment_count . " ";
                            }

                            $title = $row2['blog_title'];
                            (strlen($title) > 28) ? $head = substr($title, 0, 28) . '...' : $head = $title;

                    ?>

                            <div class="blog-content">
                                <img src="./admin/php/blog/<?php echo  $row2['blog_img'] ?>" alt="">
                                <div class="blog-title">
                                    <h3> <?php echo $head  ?></h3>
                                    <a href="view.php?blog_id=<?php echo $row2['blog_id']; ?> ">
                                        <button class="btn btn-blog">Read More</button>
                                    </a>
                                    <span> <i class="fa fa-calendar-alt"></i> <?php echo $row2['time'] ?></span>
                                    <div class="infos">
                                        <span> <a href="#"><i class="fa fa-comments"></i> <b class="numb"><?php echo $comments ?>
                                                </b></a></span>
                                    </div>
                                </div>
                            </div>
                    <?php

                        }
                    }

                    ?>

                </div>

                <div class="owl-navigation">
                    <span class="owl-nav-prev"><i class="fa fa-long-arrow-alt-left"></i></span>
                    <span class="owl-nav-next"><i class="fa fa-long-arrow-alt-right"></i></span>
                </div>

            </section>

            <!--============x======= Blog carousel ========x=========  -->

            <!--=================== Site Main section =================  -->

            <section class="section-2 container-fluid mt-5" id="sticky-activator">
                <div class="row">
                    <div class="posts">

                        <div class="row">

                            <!-- =============== Cards for posts ======================== -->
                            <?php include "php/blog_fash.php" ?>
                        </div>
                        <div class="pagination">
                            <?php
                            $pr_sql = "SELECT* FROM blog_posts WHERE blog_category = 'Fashion'";
                            $pr_result = mysqli_query($conn, $pr_sql);
                            $total_record = mysqli_num_rows($pr_result);
                            $total_page = ceil($total_record / $num_per_page);

                            if ($page > 1) {
                                echo ("
    <a href='./fashion.php?page=" . ($page - 1) . "'  class='btn btn-primary text-light btn-hover px-2 py-2'> <i class='fa fa-arrow-left'></i> Prev</a> ");
                            }

                            if ($page >= 1 && $page <= $total_page) {
                                echo ("<a href='./fashion.php?page=" . ($page + 1) . "'  class='btn btn-primary text-light btn-hover px-2 py-2'>Next <i class='fa fa-arrow-right'></i></a>");
                            }
                            ?>
                        </div>
                    </div>

                    <aside class="sidebar">
                        <div class="advert">
                            <div class="advert-img">
                                <img src="./images2/bbb.jpg" class="img-fluid rounded-lg" alt="advert">
                            </div>
                        </div>
                        <div class="advert">
                            <div class="advert-img">
                                <img src="./images2/bbb.jpg" class="img-fluid rounded-lg" alt="advert">
                            </div>
                        </div>
                        <div class="advert">
                            <div class="advert-img">
                                <img src="./images2/bbb.jpg" class="img-fluid rounded-lg" alt="advert">
                            </div>
                        </div>

                        <br>
                        <br>
                        <!-- Old posts -->
                        <div class="old-posts">
                            <h3>Old Posts</h3>
                            <div class="posts col-md-12 ol-sm-12">

                                <div class="row">

                                    <?php

                                    ?>

                                    <!-- =============== Cards for posts ======================== -->
                                    <?php include_once './php/old_call.php' ?>

                                </div>
                            </div>
                        </div>

                    </aside>

                </div>

            </section>

            <!--==============x==== Site Main section ======x==========  -->

        </main>

        <!--====================  Main site section ==================  -->


        <!--==================== Footer Section ==================  -->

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
                        <a href="fashion.php">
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
                    Copyright &copy;<?php echo date('Y'); ?> All rights reserved | made by <a href="#">Peristera Technologies</a>
                </h4>
            </div>

            <div class="move-up">
                <span><i class="fas fa-chevron-up fa-2x"></i></span>
            </div>
        </footer>

        <!--===========x========  Footer Section ==========x=======  -->

        <!-- script jquery -->

        <script src="./js/jquery3.4.1.min.js"></script>

        <!-- <script src="./js/jquery.min.js"></script> -->


        <!-- Owl Carousel -->
        <script src="./js/owl.carousel.min.js"></script>


        <!-- script bootstrap -->
        <script src="./js/aos.js"></script>

        <!-- script bootstrap -->
        <script src="./js/bootstrap4.js"></script>

        <!-- custom script  -->



        <script>
            AOS.init({
                offset: 400,
                duration: 1000,
            });

            $(document).ready(function() {
                let navbar = $('.navbar');

                $(window).scroll(function() {

                    let oTop = $('#sticky-activator').offset().top - window.innerHeight;
                    if ($(window).scrollTop() > oTop) {
                        navbar.addClass("sticky");
                    } else {
                        navbar.removeClass("sticky");
                    }
                });
                $('#Upload').click(function() {
                    $.ajax({
                        type: 'POST',
                        url: 'php/profile.php',
                        data: {
                            form: $('#form').val()
                        },
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        success: function(data) {
                            $('#Upload').html(data);
                            $('#loader').hide();
                            $('#Upload').show();
                        },
                    });
                });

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

                $('.owl-carousel').owlCarousel({
                    loop: true,
                    autoplay: true,
                    autoplayTimeout: 7000,
                    dots: false,
                    nav: true,
                    navText: [$('.owl-navigation .owl-nav-prev'), $('.owl-navigation .owl-nav-next')],
                    responsive: responsive
                });

                $(' footer .move-up span').click(function() {
                    $('html, body').animate({
                        scrollTop: 0,
                    }, 1000)
                })
            });

            // add active class in selected list item
            let list = document.querySelectorAll('.nav-link');
            for (let i = 0; i < list.length; i++) {
                list[i].onclick = function() {
                    let j = 0;
                    while (j < list.length) {
                        list[j++].className = 'nav-link';
                    }
                    list[i].className = 'nav-link active';
                }
            }

            let dropNav = document.querySelectorAll('.drop-nav');
            for (let e = 0; e < dropNav.length; e++) {
                dropNav[e].onclick = function() {
                    let j = 0;
                    while (j < dropNav.length) {
                        dropNav[j++].className = 'drop-nav';
                    }
                    dropNav[e].className = 'drop-nav active';
                }
            }


            /** active nav menu */

            var searchBtn = document.querySelector('.search button');
            var searchIcon = document.querySelector('.search button i');
            var searchBar = document.querySelector('.search input');

            searchBtn.onclick = () => {
                searchBar.classList.toggle("active");
                searchBar.value = "";
                searchBar.focus();
                searchIcon.classList.toggle("active");
            }

            $(document).ready(function() {
                $("#search_val").keypress(function() {
                    location.href = "search.php";
                    $.ajax({
                        type: 'POST',
                        url: 'php/search.php',
                        data: {
                            name: $("#search").val(),
                        },
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        success: function(data) {
                            $("#output").html(data);
                            $('#loader').hide();
                        }
                    });
                });
            });
        </script>
        <!-- <script src="./js/index.js"></script> -->
        <!-- <script src="./js/blog_call.js"></script> -->



    </body>

    </html>