<?php


session_start();
require_once "config.php";


$sql = "SELECT* FROM admintable WHERE NOT admin_id = {$_SESSION['admin_id']}  AND (FirstName  LIKE '%". $_POST['adminName'] ."%' )";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    while ($row = mysqli_fetch_assoc($result)){
        echo "  <tr>
                        <td>".$row['admin_id']."</td>
                        <td>".$row['FirstName'] ." ". $row['LastName'] ."</td>
                        <td>".$row['Email']."</td>
                        <td>".$row['status']."</td>
                       <td> <img src='Uploads/".$row["img"]."'  class='rounded-circle' style='width: 50px; height: 50px' /> </td>
    </tr>";
    }
}else{
    echo "<tr><td>NO result<td></tr>";
}
?>