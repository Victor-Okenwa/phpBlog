<?php

# HERE IS FOR THE ADMIN SIDE FOR THE REPORTED COMMENTS
# USING JS CONFIRM BOXES WE WILL DELETE THE ID FETCHED FORM THE DATA-ID ATTR
# IT CAN BE A REPLY ID OR A COMMENT ID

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
        .report:hover {
            background: gray !important;
            transition: .5s ease;
            color: #fff;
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
            <form class="d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" method="post">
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
                echo '<h3 class="success-msg bg-success p-2 text-light"> <i class="fas fa-check"></i>' . $_SESSION['success'] . ' </h3>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['failed']) && $_SESSION['failed'] != ' ') {
                echo '<h3 class="error-msg bg-danger p-2 text-light d-none"><i class="fas fa-times"></i> ' . $_SESSION['failed'] . ' </h3>';
                unset($_SESSION['failed']);
            }
            ?>

            <!-- <input type='text' class='theText d-noe' <?php //$_SESSION['commentGet'] = "value='' " 
                                                            ?> > -->
            <div class="table-responsive">

                <div class="gif transition d-none">
                    <img src="./gifs/4 Fading blocks (1).gif" alt="">
                </div>

                <!-- <div class="mesages">
                    <div class="error-msg bg-danger p-2 text-light d-none"><i class="fas fa-times"></i> Error in deleting report</div>
                    <div class="success-msg bg-success p-2 text-light d-none"> <i class="fas fa-check"></i> Report delete was successful</div>
                </div> -->
                <?php
                $results_per_page = 10;
                $sql_reports = "SELECT * FROM reports";
                $query_reports = mysqli_query($conn, $sql_reports);
                $number_of_results = mysqli_num_rows($query_reports);

                if ($number_of_results >= 15) {
                    $results_per_page = 5;
                } elseif ($number_of_results >= 50) {
                    $results_per_page = 10;
                } elseif ($number_of_results >= 100) {
                    $results_per_page = 20;
                } elseif ($number_of_results >= 200) {
                    $results_per_page = 100;
                }
                $number_of_pages = ceil($number_of_results / $results_per_page);


                if (!isset($_GET['page'])) {
                    $page = 1;
                } else {
                    $page = $_GET['page'];
                    $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> ' . $_GET['page'] . ' of ' . $number_of_pages . ' </span>';
                }

                $this_page_first_result = ($page - 1) * $results_per_page;
                $sql_reports = "SELECT * FROM reports ORDER BY reportID desc LIMIT " . $this_page_first_result  . ' , ' .  $results_per_page;
                $query_reports = mysqli_query($conn, $sql_reports);
                $numrows = mysqli_num_rows($query_reports);

                if ($numrows > 0) {
                    for ($page = 1; $page <= $number_of_pages; $page++) {
                        echo '<a href="reports.php?page= ' . $page .  ' "  class="btn" style="overflow: visible"> ' . $page . '</a> ';
                    }
                    if (!isset($page_len)) {
                        echo   $page_len = '<span class=" text-gray-500" style="margin-left: 80px;"> <i class="fa fa-file-alt"></i> 1 of ' . $number_of_pages . ' </span>';
                    } else {
                        echo  $page_len;
                    }
                    echo '<br>';
                    echo '<br>';
                    $query_reports = mysqli_query($conn, "SELECT * FROM reports Order by reportID desc");
                    while ($fetch = mysqli_fetch_assoc($query_reports)) {
                        $clientID = $fetch['userID'];
                        $query_reporter = mysqli_query($conn, "SELECT* FROM register WHERE unique_id = $clientID");
                        $fetch_2 = mysqli_fetch_assoc($query_reporter);
                        $name = $fetch_2['FirstName'] . " " . $fetch_2['LastName'];

                        echo $name;
                ?>


                        <div id="output" class="">
                            <div id="" class="report bg-gray-100 p-2 mb-2 rounded-sm border">

                                <h5 class="" style="font-size: 18px"><?php echo $name . "<b> Reported this </b>";
                                    if ($fetch['commentID'] == '0') {
                                        echo "<b> Reply </b>";
                                    } else {
                                        echo "<b> Comment </b>";
                                    }
                                    echo "<span class='comment'>" . $fetch['comment_from_rep'] . "</span>" . "<b> BY </b>";
                                    if ($fetch['reporteeID'] == $_SESSION['unique_id']) {
                                        echo "You";
                                    } else {
                                        echo $fetch['name_reportee'];
                                    }
                                    echo ", <b>Issue: </b>" . $fetch['report'] . '. <b> ON- </b> ' . $fetch['reportedON'] ?> <br>


                                    <a href="../view.php?blog_id=<?php echo $fetch['blogID'] ?>" class="btn btn-warning" style="font-size: 14px;" target="_blank">View</a>

                                    <a href="./comments.php?commentGet=<?php echo $fetch['comment_from_rep'] ?>&&*#?/=-?>?#@*`(#)@!%%+#@" class="comAD btn btn-success" style="font-size: 14px;" data-comment="<?php echo $fetch['comment_from_rep'] ?>" onclick="targetComm(this)">Sort for comment</a>

                                    <a class="deleteRequest btn btn-danger" style="font-size: 14px;" onclick="deleteBtn(this)" data-rep="<?php echo $fetch['reportID'] ?>" data-toggle="modal" data-target="#reportDelete" >Delete request</a>
                                </h5>
                            </div>
                        </div>


                <?php
                    }
                } else {
                    echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";
                }
                ?>

            </div>

            <!-- Modal -->
<div class="modal fade" id="reportDelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Are yo sure you want to delete this report?</label></h5>
      </div>
      <form action="./php/report_del.php" method="POST" id="registerForm">
        <div class="modal-body">
            <div class="form-group">
                    <input type="number" name="reportID" id="repVal" class="form-control" value="">
            </div>
        </div>
      <div class="modal-footer">
        <button type="button" class="btn border clear" data-toggle="modal" data-target="#reportDelete" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="deleteRep" class="btn btn-primary" id="finalDelete">Delete</button>
      </div>
      </form>
    </div>
  </div>
</div>

        </div>


        <?php
        include('includes/scripts.php');
        include('includes/footer.php');
        ?>

        <script type="text/javascript">
            $(document).ready(function() {
                // FOR SEARCH
                var search = $("#search");
                $("#search").focus(),
                    $("#search").keyup(function() {
                        $.ajax({
                            type: 'POST',
                            url: 'php/reports_search.php',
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

            // FOR SEARCH

            // for Delete

            function deleteBtn(id) {
                
              
                

                repID = $(id).attr("data-rep");

                repInput = $("#repVal").val(repID);
    
        }

        var successMsg = document.querySelector('.success-msg');
        var errorMsg = document.querySelector('.error-msg');

            setTimeout(function() {
                successMsg.classList.add('d-none');
            }, 3000);
        

            setTimeout(function() {
                errorMsg.classList.add('d-none');
            }, 3000);

        inputs = $("input");
        $(".clear").on("click", function(){
            inputs.val("")
        })
        </script>

</body>

</html>