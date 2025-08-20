<?php
session_start();
if(isset($_SESSION['admin_id'])){

    
    include_once "config.php";

if(isset($_POST['logout'])){
    
        $status = "Offline now";

        $sql = mysqli_query($conn, "UPDATE admintable SET status = '{$status}' WHERE admin_id = {$_SESSION['admin_id']}");

        if($sql){
            session_unset();
            session_destroy();
            header("Location: ../index.php");
        }else{
            header("Location: ../index.php");
        }

}
}
?>