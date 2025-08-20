<?php
// HERE WE ARE GETTING THE ADMIN PASSKEY

session_start();
include "config.php";

$passkey = mysqli_real_escape_string($conn, $_POST['Passkey_input']);

if (isset($_POST['passkey_btn'])) {

    if ($passkey !== " ") {

        $sql_pass = "SELECT * FROM admintable WHERE passkey = '$passkey' AND Email = '{$_SESSION['email']}'";

        $query_pass = mysqli_query($conn, $sql_pass);

        if (mysqli_num_rows($query_pass)) {

            if ($query_pass) {
                while ($row = mysqli_fetch_assoc($query_pass)) {
                    $img = $row['img'];
                    $_SESSION['admin_id'] = $row['admin_id'];

                    $id = $_SESSION['admin_id'];
                    $fname = $row['FirstName'];
                    $lname = $row['LastName'];
                    $passkey_row = $row['passkey'];
                    $email = $row['Email'];
                    $img = $row['img'];

                    if (!empty($_POST['rememberMe'])) {
                        $remember = '1';
                        $sql_rem = $conn->query("UPDATE admintable SET remember = '$remember' where
                       admin_id = $id");
                    } else {
                        $remember = '0';
                        $sql_rem = $conn->query("UPDATE admintable SET remember = '$remember' where
                        admin_id = $id");
                    }

                    $status = "Active Now";
                    $sql2 = mysqli_query($conn, "UPDATE admintable SET status = '$status', remember = '$remember' WHERE admin_id = $id");
                }
                echo "Success";
                header("Location: ../index.php");
                $_SESSION['success'] = "You are active now";
            } else {
                echo "Something went wrong";
            }
        } else {
            echo "$passkey - is a wrong Admin Passkey";
        }
    } else {
        echo "Please fill in the required input field";
    }
}
