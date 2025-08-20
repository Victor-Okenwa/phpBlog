<?php
# The VIEW PAGE
# HERE WE HAVE THE BLOG VIEW,
# COMMENT SECTION

session_start();
include_once "./php/config.php";

if (isset($_SESSION['id'])) {
    $userid = $_SESSION['id'];
} elseif (isset($_SESSION['admin_id'])) {
    $userid = $_SESSION['admin_id'];
    $uniqueID = $_SESSION['unique_id'];
}
$userid;
$uniqueID;

if (isset($_SESSION['status']) == "Active now") {
    $sql = mysqli_query($conn, "SELECT* FROM register WHERE id = '{$_SESSION['id']}'");
    if (mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        $_SESSION['img'] = $row['img'];
    }
} elseif (isset($_SESSION['admin_id'])) {
    $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = '{$_SESSION['admin_id']}'");
    if (mysqli_num_rows($sql_admin) > 0) {
        $row = mysqli_fetch_assoc($sql_admin);
    }
}



// function createCommentRow($data){
//     $conn = mysqli_connect('localhost', 'root', '', 'blog_tut');
//     global $conn;
//     $response = '
//     <div class="comment">
//         <div class="user">'. $data['FirstName'] .' '. $data['LastName'] .' &nbsp;<span class="time">'. $data['createdOn'] .'</span></div>
//         <div class="userComment">'. $data['comment'] .'</div>
//         <div class="reply"><a href="javascript:void(0)" data-commentID=" '. $data['commentID'] .' " onclick="reply(this)">REPLY</a></div>
//         <div class="replies">';
//         //  $sql = $conn->query("SELECT replies.replyID, replies.userID, FirstName, LastName, reply, DATE_FORMAT(youtubereplies.createdOn, '%Y-%m-%d') AS createdOn FROM youtubereplies INNER JOIN yusers ON youtubereplies.userID = yusers.id where youtubereplies.commentID = ". $data['id'] ." ORDER BY youtubereplies.id desc LIMIT 1");
//         //  while($dataR = $sql->fetch_assoc()){
//         //     $response .= createCommentRow($dataR);
//         // }
//          $response .='
//         </div>
//     </div>
//     ';
//     return $response;
// }

//  $_SESSION['blog_id'] = $_GET['blog_id'];

if (isset($_POST['addReply'])) {
    $replyID = $conn->real_escape_string($_POST["replyID"]);
    $userID = $conn->real_escape_string($_POST["userID"]);
    $blogID = $conn->real_escape_string($_POST["blogID"]);
    $reply = $conn->real_escape_string($_POST["reply"]);

    $conn->query("INSERT INTO replies (commentID, userID, blogID, reply, createdOn) VALUES ($replyID, $userid, $blogID, '$reply', NOW())");
}

if (isset($_POST['addReply'])) {
    $commentID = $conn->real_escape_string($_POST['commentID']);
    $comment = $conn->real_escape_string($_POST['comment']);

    if ($comment !== "") {
        $update = mysqli_query($conn, "UPDATE comments SET 
        comment = '{$comment}'
        WHERE commentID = '{$commentID}'");
    } else {
        echo $response = "Comment editor connot be left empty";
    }
}
$msg;
if (isset($_POST['Delete'])) {
    $commentID = $conn->real_escape_string($_POST['commentID']);
    $replyID = $conn->real_escape_string($_POST['replyID']);


    if ($commentID !== '') {
        $delete = mysqli_query($conn, "DELETE FROM comments WHERE commentID = $commentID");
    } else {
        $delete1 = mysqli_query($conn, "DELETE FROM replies WHERE replyID = $replyID");
    }

    if ($delete) {
        $sqlFromReplies = mysqli_query($conn, "SELECT * FROM replies WHERE commentID = $commentID");
        $sqlFromRepliesRef = mysqli_query($conn, "SELECT * FROM replies WHERE ref_id = $commentID");

        if (mysqli_num_rows($sqlFromReplies) > 0) {
            $replydelete = mysqli_query($conn, "DELETE FROM replies WHERE commentID = $commentID");
            if (mysqli_num_rows($sqlFromRepliesRef) > 0) {
                $replydelete2 = mysqli_query($conn, "DELETE FROM replies WHERE ref_id = $commentID");
            }
        } else {
        }
    } elseif ($delete1) {
        $sqlFromReplies2 = mysqli_query($conn, "SELECT * FROM replies WHERE ref_id = $replyID");

        if (mysqli_num_rows($sqlFromReplies2) > 0) {
            mysqli_query($conn, "DELETE FROM replies WHERE ref_id = $replyID");
        }
    }
}

if (isset($_POST['addComment'])) {
    $userID = $conn->real_escape_string($_POST["userID"]);
    $blogID = $conn->real_escape_string($_POST["blogID"]);
    $comment = $conn->real_escape_string($_POST["comment"]);

    if (isset($_SESSION['admin_id'])) {
        $query = mysqli_query($conn, "INSERT INTO comments (uniqueID, blog_id, comment, createdOn) VALUES ($userID, $blogID, '$comment', NOW())");
    } else {
        $query = mysqli_query($conn, "INSERT INTO comments (userID, blog_id, comment, createdOn) VALUES ($userID, $blogID, '$comment', NOW())");
    }



    if ($query) {
        echo "Inserted";
        var_dump($query);
        // header("Location: php/get_comment.php");
    }


    // $data = mysqli_fetch_assoc($sql);
    // exit(createCommentRow($data));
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

    <link rel="stylesheet" href="./css/view.css" />

    <link rel="stylesheet" href="./css/comment.css">

    <style>
        #comment-message {
            margin-left: 20px;
            color: #189a18;
            display: none;
        }

        .rotate {
            transform: rotate(90deg);
        }

        .displayCall {
            display: block !important;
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
                    <button class="btn" href="services.php" target="_self">News <i class="fa fa-caret-down"></i></button>
                    <div class="dropdown">
                        <a href="education.php" class="drop-nav">Education</a>
                        <a href="science.php" class="drop-nav">Science</a>
                        <a href="fashion.php" class="drop-nav">Fashion</a>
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
                    <img src="./admin/Uploads/<?php echo $row['img'] ?>" class="img-fluid rounded-circle" style=" height: 40px; width: 40px" alt=""></a>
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
                        echo $row['FirstName'];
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
                                        <input type="text" name="pre_img" hidden value="<?php echo $row['img'] ?>">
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
    <!--==============x=====  Navbar ==========x===========  -->
    <a href="index.php" class="btn btn-dark btn-hover text-light"> <i class="fa fa-arrow-left"></i> Back</a>
    <br>

    <br>
    <?php

    if (isset($_SESSION['img_success']) && $_SESSION['img_success'] != ' ') {
        echo '<h2 class="bg-success mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['img_success'] . ' </h2>';
        unset($_SESSION['img_success']);
    } else if (isset($_SESSION['img_failed']) && $_SESSION['img_failed'] != ' ') {
        echo '<h2 class="bg-danger mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['img_failed'] . ' </h2>';
        unset($_SESSION['img_failed']);
    }
    ?>

    <section class="container mt-5 my-2 border br-primary">



        <?php
        if (isset($_GET['blog_id'])) {
            $blog_id = $_GET['blog_id'];
            $sql_post = mysqli_query($conn, "SELECT* FROM blog_posts WHERE blog_id = $blog_id");

            if (mysqli_num_rows($sql_post) > 0) {
                $row2 = mysqli_fetch_assoc($sql_post);
            }
            $admin_id = $row2['poster_id'];
            $visibility = $row2['visible'];


            $admin_writer = mysqli_query($conn, "SELECT * FROM admintable WHERE admin_id = $admin_id ");

            $row_ad = mysqli_fetch_assoc($admin_writer);
        ?>
            <div class="title mt-5 text-center">
                <h2><?php echo $row2['blog_title'] ?></h2>
            </div>

            <div class="blog_img mb-2 ml-5">
                <img src="./admin/php/blog/<?php echo  $row2['blog_img'] ?>" class="img-fluid w-70 rounded-sm ml-5" alt="">
            </div>
            <div class="writter d-flex flex-row">
                <div class="admin-profile">
                    <img src="./admin/Uploads/<?php echo $row_ad['img'] ?>" class="rounded-circle img-fluid" style="height: 40px; width: 40px" alt="poster image">
                </div>
                <div class="admin-name mt-2 ml-2">
                    <span>Written by &nbsp; <?php echo $row_ad['FirstName']  . " " . $row_ad['LastName'] ?> | <i class="fa fa-address-book"></i></span>
                </div>
            </div>

            <div class="content mt-4" id="sticky-activator">
                &nbsp; &nbsp; <?php echo  html_entity_decode($row2['blog_content']);  ?>
            </div>

    </section>
<?php
        }
?>

<!-- =========================  Comment section ============================= -->


<?php if ($visibility == 1) {
    echo "<h2 style='margin-top: 2em; margin-left: 3em;'>Comment not allowed by admin</h2>";
} else {    ?>
    <section class="comment" style="margin-top: 5em; ">
        <div class="comment-section">
            <!-- <h3 class="text-center bg-danger text-light p-2"> <i class="fas fa-bell"></i> All comments are users own views not instigated by this blog </h3> -->
            <?php

            if (isset($_SESSION['success']) && $_SESSION['success'] != ' ') {
                echo '<h2 class="bg-success mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['success'] . ' </h2>';
                unset($_SESSION['success']);
            } else if (isset($_SESSION['error']) && $_SESSION['error'] != ' ') {
                echo '<h2 class="bg-danger mb-3 text-center p-2 text-light"> <i class="fa fa-bell"></i>  ' . $_SESSION['error'] . ' </h2>';
                unset($_SESSION['error']);
            }

            $sqlNumComments = $conn->query("SELECT * from comments where blog_id = '{$_GET['blog_id']}'");
            $numComments = $sqlNumComments->num_rows;
            ?>

            <?php
            if (isset($_SESSION['admin_id']) || isset($_SESSION['id']))

            ?>

            <?php if (isset($_SESSION['status']) == "Active now" || isset($_SESSION['admin_id'])) { ?>
                <h5 class="text-center">You are commenting as <span class="text-primary"> <?php echo $row['FirstName'] . " " .  $row['LastName'] ?> </span> <em style="font-size: 13px;"> (Please follow our community standards: no hateful speech, insultive words or religious vices)</em> </h5>
                <div class="container">

                    <!-- user id -->
                    <input type="number" hidden id="userID" value="<?php
                                                                    // if(isset($_SESSION['id'])){
                                                                    echo $_SESSION['unique_id'];
                                                                    // }elseif(isset($_SESSION['admin_id'])){
                                                                    //  echo $_SESSION['unique_id'];
                                                                    //} 
                                                                    ?>" />
                    <!-- blog id -->
                    <input type="text" hidden id="blogID" value="<?php echo $_GET['blog_id']; ?>" />

                    <!-- comment -->
                    <div class="row">
                        <div class="col-md-12" style="position: relative; overflow:hidden">
                            <textarea class="form-control" placeholder="Add Public Comment" id="mainComment" style="resize: none" class="form-control" rows="10"></textarea>
                            <span class="info-text-post  text-danger py-3 fa-2x" style="display: none;">Comment cannot be left empty</span>

                            <br> <img src="./gifs/Filling broken wheel.gif" style="display: none; position: absolute; left: 90%" height="40" width="40" align="right" id="PostLoader" alt="">
                            <button style="float: right;" class="btn btn-primary mr-2" onclick="isReply = false" id="addComment">Post comment</button>
                        </div>
                    </div>


                </div>

            <?php } else {
            echo ("<h3 class=' ml-4 '> <a href='login.php'>Signin<a> to access comment features</h3>");
        } ?>
        </div>
    </section>



    <?php $_SESSION['blog_id'] = $_GET['blog_id'] ?>

    <div class="modal fade mt-5" id="commentDelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                </div>

                <div class="modal-body">
                    <h3 class="modal-title" id="exampleModalLabel">Are you sure you want to delete this comment?</h3>

                </div>
                <!-- <form action="#" method="POST" id="deleteForm"> -->
                <div class="form-group">
                    <input type="number" hidden class="form-control" value="" id="commentID" required>
                    <input type="number" hidden class="form-control" value="" id="commentID2" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#commentDelete" data-bs-dismiss="modal">Close</button>
                    <button name="comDeleteBtn" class="btn btn-danger" id="deleteCom">Delete</button>
                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>


    <h6 class="info text-success"> </h6>
    <a href="javascript:void(0)" class="btn text-secondary" id="show-hide" onclick="showCode= false">Hide comments</a>
    <div class="comments" style="margin-top: 1em;">
        <div class="bg-danger p-2 text-light" style="font-size: 20px;">All comments are users own views, not instigated by the administration of this blog</div>
        <div class="container">
            <h3><b id="numComments"><?php echo $numComments; ?> comments</b> </h3>
            <div class="row">
                <div class="col-md-12">
                    <div class="userComments">

                    </div>
                    <!-- <div class="loading-text text-dark" style="display: none; margin-top: -10px">
                                <p> <img src="./gifs/loader2.gif" alt="" width="130px" height="130px"></p>
                            </div> -->

                </div>


            </div>

        </div>
    </div>

<?php } ?>

<div class="row replyRow ml-2" style="display: none; width: 40%;">

    <?php if (isset($_SESSION['id']) || isset($_SESSION['admin_id'])) { ?>
        <div class="col-md-12 mt-3" style="width: 30% !important;">
            <textarea class="form-control" style="resize: none;" placeholder="Add Public reply" id="replyComment" cols="6" rows="3"></textarea>
            <br> <img src="./gifs/4 Fading blocks (1).gif" width="50" style="display: none;" height="40" align="right" id="loader2" alt="">
            <button style="float: right;" class="btn btn-primary" id="addReply">Add reply</button>
            <button style="float: right;" class="btn btn-default" onclick="$('.replyRow').hide();">Close</button>
        </div>
    <?php } else {
        echo "<h5>Cannot access reply features without signin</h5>";
    } ?>
</div>




<div class="w-100 text-center  mt-5 mb-5"><strong class="fa-2x">More posts</strong></div>
<section class="Carousel" style="overflow: hidden;">


    <div class="owl-carousel owl-theme blog-post d-flex">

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
                (strlen($title) > 50) ? $head = substr($title, 0, 50) . '...' : $head = $title;

        ?>

                <div class="blog-content">
                    <img src="./admin/php/blog/<?php echo  $row2['blog_img'] ?>" class="img-fluid" alt="">
                    <div class="blog-title">
                        <h3> <?php echo $head  ?></h3>
                        <a href="view.php?blog_id=<?php echo $row2['blog_id']; ?> "> <button class="btn btn-blog btn-primary">Read More</button></a>
                        <span> <i class="fa fa-calendar-alt"></i> <?php echo $row2['time'] ?></span>
                        <div class="infos">
                            <span> <a href="#"><i class="fa fa-comments"></i> <b class="numb"><?php echo $comments ?></b></a></span>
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

<!--==================== Footer Section ==================  -->

<footer class="footer" style="margin-top: -50em;">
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
            Copyright &copy;<?php echo date('Y'); ?> All rights reserved | made by <a href="#">Peristera Technologies</a>
        </h4>
    </div>

    <div class="move-up">
        <span><i class="fas fa-chevron-up fa-2x"></i></span>
    </div>
</footer>

<!--===========x========  Footer Section ==========x=======  -->


</body>
<script src="./js/all.min.js"></script>
<script src="./js/jquery-3.2.1.min.js"></script>

<script src="./js/owl.carousel.min.js"></script>

<script src="./js/bootstrap4.js"></script>

<script>
    /** active nav menu */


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
        });
    });
</script>

<script>
    $(document).ready(function() {
        var showHide = $('#show-hide');
        var showCode = false;
        var caret = $('#caret');
        var comments = $('.comments').show();

        showHide.click(function() {
            if (showCode == false) {
                showHide.html('<span class="text-danger">Show comments</span>')
                comments.hide();
                showCode = true;
            } else if (showCode == true) {
                showHide.html("Hide comments");
                comments.show();
                showCode = false;
            }
            caret.toggleClass('rotate');
            // getAllComments(0, max);
        });

        var number = $('#commentID');

        number;


        var commentID = 0,
            max = <?php echo $numComments ?>;

        // Limited comments



        $('#addComment').on('click', function() {
            var userID = $('#userID').val();
            var blogID = $('#blogID').val();
            var comment = $('#mainComment').val();

            // var replyID = $('#replyID').attr('data-CommentID');


            if (comment.length > 0) {
                $.ajax({
                    url: 'view.php',
                    method: 'POST',
                    dataType: 'text',
                    data: {
                        addComment: 1,
                        userID: userID,
                        blogID: blogID,
                        comment: comment
                    },
                    beforeSend: function() {
                        $('#PostLoader').show();
                        $('#addComment').hide();
                    },
                    success: function(response) {
                        max++;
                        $("#numComments").text(max + " Comments");
                        $('#addComment').show();
                        $(".userComments").prepend(response);
                        $("#mainComment").val("");
                        window.location = window.location;

                    },
                    complete: function() {
                        $(".PostLoader").hide();
                    }
                });
            } else {
                $(".info-text-post").addClass("displayCall");
                setTimeout(function() {
                    $(".info-text-post").removeClass("displayCall");
                }, 3000);
            }
        });

        $('#deleteCom').on('click', function() {
            var commentID = $('#commentID').val();
            var replyID = $('#commentID2').val();
            $.ajax({
                url: 'view.php',
                method: 'POST',
                dataType: 'text',
                data: {
                    Delete: 1,
                    commentID: commentID,
                    replyID: replyID
                },
                success: function(response) {
                    alert("Comment was deleted");
                    window.location = window.location;
                    if (replyID.val() !== '') {
                        max--;
                        window.location = window.location;
                    } else {
                        window.location = window.location;
                    }
                }
            })
        });
    });

    $('#addReply').on('click', function() {
        var userID = $('#userID').val();
        var blogID = $('#blogID').val();
        // idGet = $('').attr('data-CommentID');

        reply = $("#replyComment").val();
        var replyID = $('#replyID').attr('data-CommentID');
        if (reply.length > 0) {
            $.ajax({
                url: 'view.php',
                method: 'POST',
                dataType: 'text',
                data: {
                    addReply: 1,
                    userID: userID,
                    blogID: blogID,
                    reply: reply,
                    replyID: replyID
                },
                beforeSend: function() {
                    $('#loader2').show();
                    $('#addReply').hide();
                },
                success: function(response) {
                    $('#loader2').hide();
                    $('#addReply').show();
                    $("#replyComment").val("");
                    $(".info").html("<i class='fa fa-bell'></i> Reply post was successful");
                    window.location = window.location;
                }
            });
        } else {
            alert('Reply cannot be left empty');
        }

    });

    function target2(getter2) {
        idCaller2 = $(getter2).attr('data-replyID');
        $('#deleteSend2').val(idCaller2);
    }

    function target() {
        idCaller = $(getter);
        $('#deleteSend').val(idCaller);
    }

    // function reply(caller){
    //         commentID = $(caller).attr('data-CommentID');
    //         $(".replyRow").insertAfter($(caller));
    //         $(".replyRow").show();
    //         $("#replyComment").focus();

    //     }

    setInterval(function() {
        // filter = ()=>{
        //     let start = 0, end = 5, max = max;

        //     if(max > end){

        //     }
        // }
        $.ajax({
            url: 'get_comment.php',
            beforeSend: function() {
                clearInterval();

                // $(".loading-text").show();

            },

            success: function(response) {
                $('.userComments').html(response);
                $(".loading-text").show();
                // $(".loading-text").stop(true, false)

            },

            complete: function() {
                $(".loading-text").hide();

                clearInterval();
            }
        })

    }, 900);
</script>

</html>