<?php
session_start();
require_once "config.php";

if (isset($_POST['deleteRep'])) {

  echo  $delete_id = $_POST['reportID'];

    
     $delete_clear = $conn->query("DELETE FROM reports WHERE reportID = $delete_id");

    if ($delete_clear) {
        echo "Was deleted";
        $_SESSION['success'] = "Report delete was successful";
          header("location: ../reports.php");
        } else {
          $_SESSION['failed'] = "Error in deleting report";
          header("location: ../reports.php");
    }
  

}
