<!-- ================== For check box =================== -->

<?php

session_start();

require "php/config.php";

if (isset($_POST['search_data'])) {
    $id = $_POST['id'];
    $visible = $_POST['visible'];

    $sql_box = mysqli_query($conn, "UPDATE register SET visible = $visible WHERE id = $id");
}

if (isset($_POST['delete_multiple_data'])) {

    $sql_call = mysqli_query($conn, "SELECT * FROM register WHERE visible = 1");
    while ($row = mysqli_fetch_assoc($sql_call)) {
        $unique_id = $row['unique_id'];

        $delete_data = mysqli_query($conn, "DELETE FROM register WHERE visible = 1");

        if ($delete_data) {
            $_SESSION['success'] = "The data was deleted";
            // header("Location: ./users.php");

            $comments_f_user = mysqli_query($conn, "SELECT * FROM comments where userID = $unique_id");
            echo $com_num = mysqli_num_rows($comments_f_user);

            $repl_f_user = mysqli_query($conn, "SELECT * FROM replies WHERE userID = $unique_id");
            echo $repl_num = mysqli_num_rows($repl_f_user);

            if ($com_num > 0) {
                mysqli_query($conn, "DELETE FROM comments WHERE userID = $unique_id");
            }

            if ($repl_num > 0) {
                mysqli_query($conn, "DELETE FROM replies WHERE userID = $unique_id");
            }

            $path = "../php/Upload/" . $row['img'] . " ";
            if (file_exists("../php/Upload/" . $row['img'] . "")) {
                unlink("../php/Upload/" . $row['img'] . "");
            } else {
            }
            $_SESSION['success'] = "The data selected was deleted!";
            header("Location: ./users.php");
        } else {
            $_SESSION['failed'] = "The data was not deleted due to internal errors";
            header("Location: ./users.php");
        }
    }
}


#  *******   FOR BLOG CHECKBOX

if (isset($_POST['search_blog'])) {
    echo   $bog_id = $_POST['blogId'];
    echo $visible = $_POST['visible'];

    $sql_box = mysqli_query($conn, "UPDATE blog_posts SET visible = '$visible' WHERE blog_id = $blog_id");
}

if (isset($_POST['delete_multi_blog'])) {
}

?>