<?php
// sleep(4);

// echo phpinfo();


session_start();

include_once "php/config.php";

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);


if (!empty($email) && !empty($password)) {

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = mysqli_query($conn, "SELECT* FROM register WHERE Email = '{$email}' AND Password = '{$password}'");
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $sql2 = mysqli_query($conn, "SELECT* FROM admintable WHERE Email = '{$email}'");

        if (mysqli_num_rows($sql) > 0) { //if all matched

            $status = "Active now";
            while ($row = mysqli_fetch_assoc($sql)) {
                $_SESSION['id'] = $row['id'];
                $sql3 = mysqli_query($conn, "UPDATE register SET status = '{$status}' where id = {$_SESSION['id']}");
                if ($sql3) {
                    // $_SESSION['password'] = $row['Password'];
                    $_SESSION['unique_id'] = $row['unique_id'];
                    $img = $row['img'];
                    $_SESSION['status'] = $row['status'];
                    $_SESSION['email'] = $row['Email'];


                    if (!empty($_POST['rememberMe'])) {
                        setcookie("userId", $_SESSION['id'], time() + 8035200);
                        setcookie("uniqueId", $_SESSION['unique_id'], time() + 8035200);
                        setcookie("Email", $_POST['email'], time() + 8035200);
                        setcookie("Password", $_POST['password'], time() + 8035200);
                    } else {
                        setcookie("userId");
                        setcookie("uniqueId");
                        setcookie("Email");
                        setcookie("Password");
                    }
                }
            }
            echo ("success");
            // header("Location: index.php");
        } else if (mysqli_num_rows($sql2) > 0) {
            $data = mysqli_fetch_assoc($sql2);
            $hashed = $data['Password'];
            if (password_verify($password, $hashed)) {
                // echo "success";
                echo "Admin data";
                // header("Location: admin/passkey.php");
            } else echo "password not correct";
            while ($row = mysqli_fetch_assoc($sql2)) {
                $img = $row['img'];
                $_SESSION['password'] = $row['Password'];
                $_SESSION['name'] = $row['FirstName'];
            }
            $_SESSION['admin_id'] = $data['admin_id'];
            $_SESSION['unique_id'] = $data['unique_id'];
            $_SESSION['name'] = $data['FirstName'] . " " . $data['LastName'];
            $_SESSION['email'] = $email;

            if (!empty($_POST['rememberMe'])) {
                setcookie("userId", $_SESSION['admin_id'], time() + 8035200);
                setcookie("uniqueId", $_SESSION['unique_id'], time() + 8035200);
                setcookie("Email", $_POST['email'], time() + 8035200);
                setcookie("Password", $_POST['password'], time() + 8035200);
            } else {
                setcookie("userId", "");
                setcookie("uniqueId", "");
                setcookie("Email", "");
                setcookie("Password", "");
            }
        } else {
            echo "Looks like the Email or password is incorrect!<h2>";
        }
    } else {
        echo "Email must have @ and .";
    }
} else {
    echo "All Input fields are required!";
    exit();
}
