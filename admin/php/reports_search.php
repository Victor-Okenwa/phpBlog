<?php
session_start();
require_once "config.php";


$sql = "SELECT* FROM reports WHERE report LIKE '%{$_POST['name']}%' OR comment_from_rep LIKE '%{$_POST['name']}%' OR name_reportee LIKE '%{$_POST['name']}%'";

$sql_reports= "SELECT * FROM reports ORDER BY reportID";
$query_reports= mysqli_query($conn, $sql_reports);


// if(isset($_POST['search'])){
    //     header("Location: ../allblog.php");
    // }
    
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result)>0){
    while ($fetch = mysqli_fetch_assoc($result)){
        
$clientID = $fetch['userID'];
$query_reporter = mysqli_query($conn, "SELECT* FROM register WHERE unique_id = $clientID");
$fetch_2 = mysqli_fetch_assoc($query_reporter);
$name = $fetch_2['FirstName'] ." ". $fetch_2['LastName'];
        ?>
    <div id="" class="report bg-gray-100 p-2 mb-2 rounded-sm border">
            <h5 class="" style="font-size: 18px"><?php  echo $name ."<b> Reported this </b>"; if($fetch['commentID'] == '0'){echo "<b> Reply </b>";}else{echo "<b> Comment </b>";} echo $fetch['comment_from_rep'] ."<b> BY </b>";
        if($fetch['reporteeID'] == $_SESSION['unique_id']){echo "You";} else{echo $fetch['name_reportee'];} ", <b>Issue: </b>". $fetch['report'] .'. ON '. $fetch['reportedON'] ?> <br>
                    <a href="../view.php?blog_id=<?php echo $fetch['blogID'] ?>" class="btn btn-warning" style="font-size: 14px;" target="_blank">View</a>
                    <a href="" class="btn btn-danger" style="font-size: 14px;">Delete request</a>
        </h5>
    </div>

<?php
    }
}else{
    echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;😟No result found</h2></div>";
}
?>