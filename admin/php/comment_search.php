<?php


session_start();
require_once "config.php";


$sql =  mysqli_query($conn, "SELECT* FROM comments WHERE userID != 0 && comment LIKE '%{$_POST['title']}%'");
$sql2 = mysqli_query($conn, "SELECT* FROM replies WHERE userID != 0 && reply LIKE '%{$_POST['title']}%'");

$numrows1 = mysqli_num_rows($sql);
$numrows2 = mysqli_num_rows($sql2);
global $bool;
if($numrows1 > 0){
$bool = 0;
}elseif($numrows2 >0){
    $bool = 1;
}


// $result = mysqli_query($conn, $sql);
// $result2 = mysqli_query($conn, $sql2);

if($bool == 0){
    while($row = mysqli_fetch_assoc($sql)){
        $id = $row['userID'];
                $sql_table = mysqli_query($conn, "SELECT* FROM register WHERE unique_id = $id");
                $row_table = mysqli_fetch_assoc($sql_table);
        ?> 
        <tr>
                <td><?php echo $row['blog_id'] ?></td>
                <td><?php echo $row['comment'] ?></td>
                <td><?php echo $row_table['FirstName'] ." ". $row_table['LastName']; ?></td>
                <td>NO</td>
                <td><?php echo $row['createdOn']?></td>
                <td><a href="../view.php?blog_id=<?php echo $row['blog_id'] ?>" class="btn btn-warning" style="font-size: 14px;" target="_blank">View</a></td>
                <td><a href="" class="btn btn-danger" style="font-size: 14px;">Delete comment</a></td>
            </tr>
    <?php
    }
}elseif($bool == 1){
    while($row2 = mysqli_fetch_assoc($sql2)){
        $id = $row2['userID'];
        $sql_table = mysqli_query($conn, "SELECT* FROM register WHERE unique_id = $id");
        $row_table = mysqli_fetch_assoc($sql_table);
        ?> 
        <tr>
                <td><?php echo $row2['blogID'] ?></td>
                <td><?php echo $row2['reply'] ?></td>
                <td><?php echo $row_table['FirstName'] ." ". $row_table['LastName']; ?></td>
                <td>YES</td>
                <td><?php echo $row2['createdOn'] ?></td>
                <td><a href="../view.php?blog_id=<?php echo $row2['blogID'] ?>" class="btn btn-warning" style="font-size: 14px;" target="_blank">View</a></td>
                <td><a href="" class="btn btn-danger" style="font-size: 14px;">Delete comment</a></td>
            
    </tr>
    <?php
    }
}

else{
    echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";
}
?>