<?php
session_start();
include_once "php/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
} else {
    $sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
    $row_admin = $sql_admin->fetch_assoc();
}
include('includes/header.php');
include('includes/navbar.php');

$admin_rank = $row_admin['admin_rank'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>
    .bg-black {
        background: black !important;
    }
</style>

<body>

    <div class="container-fluid ">
        <!-- Data Example -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
            <form class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                <div class="input-group">
                    <input type="search" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" name="name" id="search">
                    <div class="input-group-append">
                        <button class="btn btn-primary disabled" type="button" name="searchBtn">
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
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $row['FirstName'] . " " . $row['LastName']  ?></span>
                        <img class="img-profile rounded-circle" src="Uploads/<?php echo $row['img'] ?>">
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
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
        <div class="card-body">
            <?php
            if (isset($_SESSION['success']) && $_SESSION['success'] != ' ') {
                echo '<h2 class-"bg-danger"> ' . $_SESSION['success'] . ' </h2>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['failed']) && $_SESSION['failed'] != ' ') {
                echo '<h2 class="bg-primary"> ' . $_SESSION['failed'] . ' </h2>';
                unset($_SESSION['failed']);
            }
            ?>
            <div class="table-responsive">
                <?php
                include "php/config.php";
                $results_per_page = 20;
                $sql_blog = "SELECT * FROM blog_posts";
                $query_blog = mysqli_query($conn, $sql_blog);
                $number_of_results = mysqli_num_rows($query_blog);

                if ($number_of_results >= 50) {
                    $results_per_page = $results_per_page;
                } elseif ($number_of_results >= 50) {
                    $results_per_page = 10;
                } elseif ($number_of_results >= 100) {
                    $results_per_page = 20;
                } elseif ($number_of_results >= 200) {
                    $results_per_page = 100;
                } elseif ($number_of_results >= 1000) {
                    $results_per_page = 500;
                } elseif ($number_of_results >= 5000) {
                    $results_per_page = 4000;
                } elseif ($number_of_results >= 40000) {
                    $results_per_page = 10000;
                }
                $number_of_pages = ceil($number_of_results / $results_per_page);


                if (!isset($_GET['page'])) {
                    $page = 1;
                } else {
                    $page = $_GET['page'];
                    $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> ' . $_GET['page'] . ' of ' . $number_of_pages . ' </span>';
                }

                $this_page_first_result = ($page - 1) * $results_per_page;
                $sql_blog = "SELECT * FROM blog_posts ORDER BY blog_title LIMIT " . $this_page_first_result  . ' , ' .  $results_per_page;
                $query_blog = mysqli_query($conn, $sql_blog);
                ?>
                <!-- <div id="txt"> <img src="./gifs/Fidget-spinner.gif" class="img-fluid" id="loader2" style="display: none;" height="30px" width="40px" alt="" /></div> -->
                <?php
                if ($admin_rank != NULL) {
                ?>

                    <h3 id="txt" class="text-center p-1 text-gray position-fixed border" style="width: 70%;  background-color: rgba(46, 46, 46, 0.151); border-radius: 3px;">
                        </h4>


                        <form action="checkbox.php" method="POST">
                            <button type="submit" class="mr-5 btn btn-danger d-none" id="multiDelete" name="delete_multi_blog">
                                Delete Multiple Data
                            </button>
                        </form>
                    <?php  } else {
                } ?>
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <?php
                                if ($admin_rank != NULL) {
                                ?>
                                    <th> Check </th>
                                <?php  } else {
                                } ?>
                                <th>Blog id</th>
                                <th>Title</th>
                                <th>Create Date</th>
                                <th>Blog category</th>
                                <th>Blog type</th>
                                <th>Blog Img</th>
                                <th>Poster</th>
                                <th>Edit</th>
                                <th>Archive</th>
                                <th>DELETE</th>
                            </tr>
                        </thead>
                        <tbody id="output">

                            <?php
                            if (mysqli_num_rows($query_blog) > 0) {

                                while ($row_blog = mysqli_fetch_assoc($query_blog)) {

                            ?>
                                    <tr class="<?php echo $row_blog['visible'] == 1 ? "bg-black text-light" : "" ?>">
                                        <?php
                                        if ($admin_rank != NULL) {
                                        ?>
                                            <td>
                                                <input type="checkbox" id="check" onclick="toggleCheckBox(this)" style="cursor: pointer" class="btn btn-dark" value="<?php echo $row_blog['blog_id'] ?>" <?php echo $row_blog['visible'] == 1 ? "checked" : "" ?> />
                                            </td>
                                        <?php  } else {
                                        } ?>
                                        <td><?php echo $row_blog['blog_id']; ?> </td>
                                        <td><?php echo $row_blog['blog_title'] ?></td>
                                        <td><?php echo $row_blog['time']; ?></td>
                                        <td><?php echo $row_blog['blog_category']; ?></td>
                                        <td><?php echo $row_blog['blog_type']; ?></td>
                                        <td> <img src="php/Blog/<?php echo $row_blog['blog_img']; ?>" class="rounded-circle" style="width: 50px; height: 50px" alt=""></td>
                                        <?php $poster_id = $row_blog['poster_id']; ?>

                                        <?php $query_poster = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = $poster_id");
                                        $row_poster = mysqli_fetch_assoc($query_poster);
                                        //   echo $admin_rank = $row_poster['admin_rank'];
                                        ?>
                                        <td> <?php echo $row_poster['FirstName'] . " " . $row_poster['LastName'] ?> </td>
                                        <!-- EDIT BLOG -->
                                        <td>
                                            <?php if ($_SESSION['admin_id'] == $poster_id) {  ?>
                                                <div class="card-header">
                                                    <h6 class="m-0 font-weight-bold text-primary">
                                                        <form action="blog_seek.php" method="POST">
                                                            <input type="number" hidden name="edit_id" value="<?php echo ($row_blog['blog_id']); ?>">
                                                            <input type="submit" value="Edit" name="Call_id" class="btn btn-dark">
                                                        </form>
                                                    <?php } else {
                                                    ?>
                                                        <h6>Post only editable by the poster</h6>
                                                    <?php
                                                }
                                                    ?>
                                                    </h6>
                                                </div>
                                        </td>
                                        <!-- ARCHIVE -->

                                        <td>
                                            <?php if ($_SESSION['admin_id'] == $poster_id || $admin_rank != NULL) {  ?>
                                                <form action="./blog_seek.php" method="POST">
                                                    <input type="text" name="sendToArchive" hidden value="<?php echo $row_blog['post_id'] ?>">
                                                    <input class="btn btn-warning" name="archiverBtn" type="submit" value="Archive" />
                                                </form>
                                            <?php  } else { ?>
                                                <h6>Post only archivable by poster or main_admin</h6>
                                            <?php  } ?>
                                            </h6>
                                        </td>

                                        <!-- DELETE -->
                                        <td>
                                            <?php if ($_SESSION['admin_id'] == $poster_id || $admin_rank != NULL) {  ?>
                                                <a href="delete.php?blog_id=<?php echo $row_blog['post_id'] ?>" type="button" class="btn btn-danger">Delete </a>
                                            <?php  } else { ?>
                                                <h6>Post only deletable by poster or main_admin</h6>
                                            <?php  } ?>
                                            </h6>
                                        </td>
                                        <td style="display:none;" id="loader"><img src="./gifs/Fidget-spinner.gif" id="loader" width="50" height="50" style="display:none;" alt=""></td>
                                    </tr>
                            <?php
                                }
                                for ($page = 1; $page <= $number_of_pages; $page++) {
                                    echo '<a href="allblog.php?page= ' . $page .  ' "  class="btn"> ' . $page . '</a> ';
                                }
                                if (!isset($page_len)) {
                                    echo   $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> 1 of ' . $number_of_pages . ' </span>';
                                } else {
                                    echo  $page_len;
                                }
                            } else {
                                echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";
                            }
                            ?>
                        </tbody>
                    </table>
            </div>
        </div>




        <?php

        include('includes/scripts.php');
        include('includes/footer.php');
        ?>
        <script type="text/javascript">
            var textCount = $("#txt");

            var count = document.querySelectorAll("input:checked").length;

            textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked");


            var multiDeleteBtn = $("#multiDelete");

            

            if (count > 0) {
                multiDeleteBtn.removeClass("d-none");
                textCount.removeClass("d-none")
                textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked")

            } else {
                multiDeleteBtn.addClass("d-none");
                textCount.addClass("d-none");
            }


            function toggleCheckBox(box) {

                // var parent = $(box).parent("tr").length;
                // alert(parent)
                var textCount = $("#txt");
                textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked");


                var count = document.querySelectorAll("input:checked").length;
                var multiDeleteBtn = $("#multiDelete");

                if (count > 0) {
                    multiDeleteBtn.removeClass("d-none");
                    textCount.removeClass("d-none");
                    textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked")
                } else {
                    multiDeleteBtn.addClass("d-none");
                    textCount.addClass("d-none")
                }


                // fot the check box
                var blogId = $(box).attr("value");

                var tr = $(box).parent("td").parent("tr");
                
                
                if ($(box).prop("checked") == true) {
                    var visible = 1;
                    tr.addClass("bg-black text-light")
                } else {
                    var visible = 0;
                    tr.removeClass("bg-black text-light")
                }
                multiDeleteBtn.on('click', function() {

                    var conf = confirm("Are you sure?");

                    if (conf !== true) {
                        return false;

                    } else {}

                })

                var data = {
                    "search_blog": 1,
                    "blogId": blogId,
                    "visible": visible
                }
                $.ajax({
                    url: './checkbox.php',
                    method: 'POST',
                    data: data,
                })
            }
        </script>


        <script>
            // ######## SEARCH
            $(document).ready(function() {
                var name = $("#search");
                $("#search").keyup(function() {
                    $.ajax({
                        type: 'POST',
                        url: 'php/blog_search.php',
                        data: {
                            name: 1,
                            title: $("#search").val(),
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
            })


            ////////////////////////////////////

            // $("#summernote").summernote({
            //     placeholder: 'Hello Boostrap 4',
            //     tabsize: 2,
            //     height: 100
            // });
        </script>