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

    <style>
        .bg-black {
            background: black !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid ">
        <!-- Data Example -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
            <form class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" action="./php/search.php" method="post">
                <div class="input-group">
                    <input type="search" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" name="name" id="search">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" name="searchBtn">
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
            if (isset($_SESSION['sucess_user'])) {
                echo '<h2 class="bg-success"> ' . $_SESSION['success_user'] . ' </h2>';
            }
            if (isset($_SESSION['success']) && $_SESSION['success'] != ' ') {
                echo '<h2 class="bg-success text-light p-2"> ' . $_SESSION['success'] . ' </h2>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['failed']) && $_SESSION['failed'] != ' ') {
                echo '<h2 class="bg-danger text-light p-2"> ' . $_SESSION['failed'] . ' </h2>';
                unset($_SESSION['failed']);
            }
            ?>
            <div class="table-responsive d-flex row flex-wrap">
                <?php
                $results_per_page = 20;
                $sql_users = "SELECT * FROM register";
                $query_users = mysqli_query($conn, $sql_users);

                $number_of_results = mysqli_num_rows($query_users);

                if ($number_of_results >= 50) {
                    $results_per_page = 30;
                } elseif ($number_of_results >= 100) {
                    $results_per_page = 50;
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

                $sql_users = "SELECT * FROM register ORDER BY FirstName LIMIT " . $this_page_first_result  . ' , ' .  $results_per_page;
                $query_users = mysqli_query($conn, $sql_users);
                ?>
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <h4 id="txt" class="text-center p-1 fa-2x fixed-top border align-center" style="width: 70%; font-size: 18px; margin-left: 20%;  background-color: rgba(46, 46, 46, 0.151); border-radius: 3px;"> </h4>


                        <div class="card-header">
                            <?php if ($admin_rank != NULL) { ?>
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <form action="checkbox.php" method="POST">
                                        <button type="submit" class="mr-5 btn btn-danger d-none" id="multiDelete" name="delete_multiple_data">
                                            Delete Multiple Data
                                        </button>
                                    </form>
                                </h6>
                            <?php } else {
                            } ?>
                        </div>
                        <tr>
                            <?php
                            if ($admin_rank != NULL) {
                            ?>
                                <th> Check </th>
                            <?php  } else {
                            } ?>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Reg Date</th>
                            <th>Status since login</th>
                            <th>Profile</th>
                            <?php
                            if ($admin_rank != NULL) {
                            ?>
                                <th>DELETE</th>
                        </tr>
                    <?php  } else {
                            } ?>
                    </thead>
                    <tbody id="output">
                        <?php
                        if (mysqli_num_rows($query_users) > 0) {
                            while ($row_users = mysqli_fetch_assoc($query_users)) {


                        ?>
                                <tr class="<?php echo $row_users['visible'] == 1 ? "bg-black text-light" : "" ?>">
                                    <?php
                                    if ($admin_rank != NULL) {
                                    ?>
                                        <td>
                                            <input type="checkbox" id="check" onclick="toggleCheckBox(this)" style="cursor: pointer" name="userCheck" value="<?php echo $row_users['id']  ?>" <?php echo $row_users['visible'] == 1 ? "checked" : "" ?> style="width: 40px; height: 10%">
                                        </td>
                                    <?php  } else {
                                    } ?>
                                    <td><?php echo $row_users['id'];
                                        /*$_SESSION['user_id'] =  $row_users['id'];*/  ?></td>
                                    <td style="word-break: break-all;"><?php echo $row_users['FirstName'] . " " . $row_users['LastName']; ?></td>
                                    <td><?php echo $row_users['Email']; ?></td>
                                    <td><?php echo $row_users['time']; ?></td>
                                    <td><?php echo $row_users['status']; ?></td>
                                    <td>
                                        <img src="../php/Upload/<?php echo $row_users['img']; ?>" class="rounded-circle" style="width: 50px; height: 50px" alt="">
                                    </td>
                                    <?php
                                    if ($admin_rank != NULL) {
                                    ?>
                                        <td>
                                            <a href="./delete.php?user_id=<?php echo  $row_users['unique_id']; ?>" class="btn btn-danger ml-5" name="deleteCall">Delete </a>
                                        </td>
                                    <?php  } else {
                                    } ?>
                                </tr>
                        <?php
                            }
                            for ($page = 1; $page <= $number_of_pages; $page++) {
                                echo '<a href="users.php?page= ' . $page .  ' "  class="btn"> ' . $page . '</a> ';
                            }
                            if (!isset($page_len)) {
                                echo   $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> 1 of ' . $number_of_pages . ' </span>';
                            } else {
                                echo  $page_len;
                            }
                        } else {
                            echo ("No User found");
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

        <script>
            // $(document).ready(function() {

            var checkBox = $("#check");
            var textCount = $("#txt");

            var count = document.querySelectorAll("input:checked").length;
            textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked");

            var multiDeleteBtn = $("#multiDelete");

            if (count > 0) {
                multiDeleteBtn.removeClass("d-none");
                textCount.removeClass("d-none")

            } else {
                multiDeleteBtn.addClass("d-none");
                textCount.addClass("d-none");
            }

            // alert(count)


            function toggleCheckBox(box) {

                var textCount = $("#txt");
                textCount.html("Box(es) " + document.querySelectorAll("input:checked").length + " has been checked");


                var count = document.querySelectorAll("input:checked").length;
                var multiDeleteBtn = $("#multiDelete");

                if (count > 0) {
                    multiDeleteBtn.removeClass("d-none");
                    textCount.removeClass("d-none")
                } else {
                    multiDeleteBtn.addClass("d-none");
                    textCount.addClass("d-none")
                }


                // fot the check box
                var id = $(box).attr("value");
                var tr = $(box).parent("td").parent("tr");


                if ($(box).prop("checked") == true) {
                    var visible = 1;
                    tr.addClass("bg-black text-light")
                } else {
                    var visible = 0;
                    tr.removeClass("bg-black text-light")
                }

                // alert(visible)
                // alert(id)
                multiDeleteBtn.on('click', function() {

                    var conf = confirm("Are you sure?");

                    if (conf !== true) {
                        return false;

                    } else {}

                })

                var data = {
                    "search_data": 1,
                    "id": id,
                    "visible": visible
                }
                $.ajax({
                    url: 'checkbox.php',
                    method: 'POST',
                    data: data
                })


            }
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                var search = $("#search");
                // $("#search").focus(),
                $("#search").keyup(function() {
                    $.ajax({
                        type: 'POST',
                        url: 'php/search.php',
                        data: {
                            search: 1,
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