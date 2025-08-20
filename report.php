<?php
session_start();
include "./php/config.php";

if (isset($_SESSION['id']) || isset($_SESSION['admin_id'])) {
} else {
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>Cannot reply if not signed in</h1>";
    exit();
}

if (isset($_SESSION['id']) && isset($_SESSION['admin_id'])) {
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>Cannot reply if not signed in</h1>";
}
if (isset($_GET['comment_id'])) {
} elseif (isset($_GET['reply_id'])) {
} else {
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>No comment tag found, go back!</h1>";
    exit();
}
if (!isset($_GET['blog_id'])) {
    echo "<h1 class='text-center mt-5' align='center' style='margin-top: 50vh; font-family: calibri; text-transform: uppercase'>No blog tag found, go back!</h1>";
    exit();
}
if (isset($_GET['comment_id'])) {
    $comID = $_GET['comment_id'];
    $rep_id = $_GET['reply_id'];
    $blogID = $_GET['blog_id'];

    $sql_get;
    $sql_get2;

    if ($rep_id == '0') {
        $sql_comment = $conn->query("SELECT* FROM comments WHERE commentID = $comID");

        $sql_get = $conn->query("SELECT* FROM comments INNER JOIN register ON comments.userID = register.unique_id WHERE commentID = $comID");
        $sql_get2 = $conn->query("SELECT* FROM comments INNER JOIN admintable ON comments.uniqueID = admintable.unique_id WHERE commentID = $comID");
    } else {
        $sql_comment = $conn->query("SELECT* FROM replies WHERE replyID = $rep_id");

        $sql_get = $conn->query("SELECT* FROM replies INNER JOIN register ON replies.userID = register.unique_id WHERE replyID = $rep_id");
        $sql_get2 = $conn->query("SELECT* FROM replies INNER JOIN admintable ON replies.uniqueID = admintable.unique_id WHERE replyID = $rep_id");
    }
    $fetch = mysqli_fetch_assoc($sql_comment);



    $get = mysqli_fetch_assoc($sql_get);
    $get2 = mysqli_fetch_assoc($sql_get2);


    if (isset($_POST['Btn'])) {
        $commentID = $conn->real_escape_string($_POST['comment_id']);
        $userID = $conn->real_escape_string($_POST['user_id']);
        $blogID = $conn->real_escape_string($_POST['blog_id']);
        $reporteeID = $conn->real_escape_string($_POST['reportee_id']);
        $comment_to_report = $conn->real_escape_string($_POST['comment_to_report']);
        $name = $conn->real_escape_string($_POST['name']);
        $report = $conn->real_escape_string($_POST['report']);

        if ($report !== "") {
            if ($rep_id == '0') {
                if (isset($_SESSION['id'])) {
                    $sql = mysqli_query($conn, "INSERT INTO reports (commentID, blogID, userID, uniqueID, reporteeID, report, comment_from_rep, name_reportee, reportedON) VALUES ($commentID, $blogID, $userID, '0', $reporteeID, '$report', '$comment_to_report', '$name', NOW())");
                }
            } else {
                if (isset($_SESSION['id'])) {
                    $sql = mysqli_query($conn, "INSERT INTO reports (replyID, blogID, userID, uniqueID, reporteeID, report, comment_from_rep, name_reportee, reportedON) VALUES ($commentID, $blogID, $userID, '0', $reporteeID, '$report', '$comment_to_report', '$name', NOW())");
                }
            }

            if ($sql) {
                $_SESSION['success'] = " Reply was successful going back to blog page";
                header("Location: view.php?blog_id=" . $blogID . "");
            } else {
                $_SESSION['failed'] = "😥 $report Report post Unsuccessful";
            }
        } else {
            $_SESSION['failed'] = "😥Report area cannot ne left empty";
        }
    }
} else {
    echo "<h2> No comment id found </h2>";
    $fetch['comment'] = "No comment id found";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="./css/all.css">

    <link rel="stylesheet" href="./css/owl.carousel.min.css" />

    <link rel="stylesheet" href="./css/owl.theme.default.css" />

    <link rel="stylesheet" href="./css/boot4.css" />

    <link rel="stylesheet" href="./css/index.css" />

    <link rel="stylesheet" href="./css/view.css" />

    <link rel="stylesheet" href="./css/comment.css">
    <title>Document</title>
</head>

<body>
    <div class="  mt-5" id="commentEdit" tabindex="-1" aria-labelledby="">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title text-center" id="">Report <?php
                                                                        if ($get) {
                                                                            echo $name = $get['FirstName'] . " " . $get['LastName'];
                                                                        } else
                                                                            echo $name = $get2['FirstName'] . " " . $get2['LastName']; ?>'s comment</h3>
                </div>

                <?php if ($rep_id == '0') {  ?>
                    <p class="p-2" style="font-size: 20px;"><?php echo $fetch['comment']; ?></p>
                <?php  } else { ?>
                    <p class="p-2" style="font-size: 20px;"><?php echo $fetch['reply']; ?></p>
                <?php  } ?>



                <form action="" method="POST">
                    <div class="modal-body">
                        <div class="form-group mr-2 pr-2">
                            <input type="text" hidden name="comment_id" value="<?php if ($rep_id == '0') {
                                                                                    echo $_GET['comment_id'];
                                                                                } else {
                                                                                    echo $_GET['reply_id'];
                                                                                }  ?>">

                            <input type="text" hidden name="blog_id" value="<?php echo $_GET['blog_id'] ?>">
                            <input type="text" hidden name="reportee_id" value="<?php
                                                                                $user_id_call = $_GET['user_id'];
                                                                                $ad_id = $_GET['ad_id'];
                                                                                $ad_id;
                                                                                if ($user_id_call == 0) {
                                                                                    echo $ad_id;
                                                                                } else {
                                                                                    echo $user_id_call;
                                                                                }
                                                                                ?>">
                            <input type="text" hidden name="comment_to_report" value="<?php if ($rep_id == '0') {
                                                                                    echo $fetch['comment'];
                                                                                } else {
                                                                                    echo $fetch['reply'];
                                                                                } ?>">

                            <input type="text" hidden id="userID" name="user_id" value="<?php
                                                                                        if (isset($_SESSION['id'])) {
                                                                                            echo $_SESSION['unique_id'];
                                                                                        } elseif (isset($_SESSION['admin_id'])) {
                                                                                            echo $_SESSION['unique_id'];
                                                                                        } ?>" />

                            <input type="text" hidden name="name" value="<?php echo $name ?>">

                            <textarea placeholder="Why do you want to report" class="p-2" style="font-size: 18px; resize: none" name="report" id="editArea" cols="60" rows="2"></textarea>

                        </div>
                        <p id="info1" class="text-danger">
                            <?php
                            if (isset($_SESSION['failed']) && $_SESSION['failed'] !== "") {
                                echo $_SESSION['failed'];
                                unset($_SESSION['failed']);
                            }
                            ?>
                        </p>
                        <p id="info2" class="text-success">
                            <?php
                            if (isset($_SESSION['success']) && $_SESSION['success'] !== "") {
                                echo $_SESSION['success'];
                                unset($_SESSION['success']);
                            }
                            ?>
                        </p>
                    </div>
                    <div class="modal-footer">
                        <a href="./view.php?blog_id=<?php echo $_GET['blog_id'] ?>" class="btn btn-secondary"> <i class="fa fa-times"></i> Back</a>
                        <button type="submit" name="Btn" class="btn btn-danger" id="reply"> <i class="fa fa-check"></i> Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="./js/jquery-3.2.1.min.js"></script>

    <script src="./js/owl.carousel.min.js"></script>

    <script src="./js/bootstrap4.js"></script>

    <script>
        $(document).ready(function() {
            $('#editArea').focus();
        });
    </script>
</body>

</html>