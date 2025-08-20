<?php


session_start();
require_once "config.php";


$sql = "SELECT* FROM archive WHERE blog_title LIKE '%{$_POST['title']}%' OR blog_type  LIKE '%{$_POST['title']}%' OR blog_category  LIKE '%{$_POST['title']}%' OR blog_id LIKE '%{$_POST['title']}%'";

$sql_admin = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = {$_SESSION['admin_id']}");
$row_admin = $sql_admin->fetch_assoc();

$admin_rank = $row_admin['admin_rank'];


$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    while ($row = mysqli_fetch_assoc($result)){
        $_SESSION['blog_id'] = $row['blog_id'];
        ?> 
        <tr>
        <?php
                       if($row_admin['admin_rank'] != NULL){
                        ?>
                      <!-- <td>
                       <input type='checkbox' id='check' onclick='toggleCheckBox(this)' style='cursor: pointer' class='btn btn-dark' value="<?php $row['id']."   ". $row['visible'] == 1 ? 'checked' : '' ?>"   />
                        </td> -->
                       <?php
                       }else{ 
                       }
                       ?>
                        <td><?php echo $row['blog_id'] ?></td>
                        <td><?php echo $row['blog_title'] ?></td>
                        <td><?php echo $row['time']?></td>
                        <td><?php echo $row['time_stamp']?></td>
                        <td><?php echo $row['blog_category']?></td>
                        <td><?php echo $row['blog_type']?></td>
                       <td> <img src='php/blog/<?php echo $row["blog_img"] ?>'  class='rounded-circle' style='width: 50px; height: 50px' /> </td>
                       <?php  $poster_id = $row['poster_id']; ?>

                       <?php  $query_poster = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = $poster_id");
                              $row_poster = mysqli_fetch_assoc($query_poster);
                               ?>
                               <td>  <?php  echo $row_poster['FirstName'] ." ". $row_poster['LastName'] ?> </td>
                        <td>
                        <?php if($_SESSION['admin_id'] == $poster_id ||$admin_rank != NULL){  ?>
                                    <a  href="delete.php?blog_id=<?php echo $row_blog['post_id'] ?>" type="button" class="btn btn-danger">Delete </a>
                    <?php  }else{ ?>
                        <h6>Post only deletable by poster or main_admin</h6>
                    <?php  } ?>
                            </h6>
                    </td>
            
    </tr>
    <?php
    }
}else{
    echo "<div class='text-center ml-5 bg-warning p-2'><h2 class='text-light'>!&nbsp;No result found</h2></div>";
}
?>