<?php

session_start();
require_once "config.php";


$sql = "SELECT* FROM register WHERE FirstName LIKE '%{$_POST['name']}%'  OR LastName LIKE '%{$_POST['name']}%' OR Email LIKE '%{$_POST['name']}%'";

$sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
$row_admin = $sql_admin->fetch_assoc();

// if(isset($_POST['search'])){
//     header("Location: ../allblog.php");
// }

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <tr>
            <?php
            if ($row_admin['admin_rank'] != NULL) {
            ?>
                <td>
                    <input type='checkbox' id='check' onclick='toggleCheckBox(this)' style='cursor: pointer' class='btn btn-dark' value="<?php $row['id'] ?>" <?php echo $row['visible'] == 1 ? "checked" : "" ?> disabled />
                </td>
            <?php
            } else {
            }
            ?>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['FirstName'] . " " .  $row['LastName'] ?></td>
            <td><?php echo $row['Email'] ?></td>
            <td><?php echo $row['time'] ?></td>
            <td><?php echo $row['status'] ?></td>
            <td> <img src='../php/Upload/<?php echo $row['img'] ?>' class='rounded-circle' style='width: 50px; height: 50px'></td>
            <?php
            if ($row_admin['admin_rank'] != NULL) {
            ?>
                <td>
                    <a href='./delete.php?user_id=<?php echo $row['unique_id'] ?>"' class='btn btn-danger ml-5' name='deleteCall'>Delete </a>"
                </td>
            <?php } else {
            } ?>
        </tr>

        <script src="../js/jquery3.4.1.min.js"></script>
<?php
    }
} else {
    echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";
}
?>