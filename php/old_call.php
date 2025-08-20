<?php
        $sql_old = mysqli_query($conn, "SELECT* FROM blog_posts ORDER BY blog_id LIMIT 48");

        while($row_old = mysqli_fetch_assoc($sql_old)){
            $row_id = $row_old['blog_id'];
            $sql_count = mysqli_query($conn, "SELECT* FROM comments WHERE blog_id = $row_id");
            $count = mysqli_num_rows($sql_count);
        ?>

        <!-- =============== Cards for posts ======================== -->
            <div class="card col-md-12">
                <div class="card-flex w-100">
                    <a href="view.php?blog_id=<?php echo $row_old['blog_id']?>" class="row">
                        <div class="side-card-img col-md-5">
                            <img src="./admin/php/blog/<?php echo $row_old['blog_img']?>" class="img-fluid w-100" style="height: 70px !important" alt="Blog posts">
                        </div>
                    <div class="card-title col-md-5">
                        <h3><?php echo $row_old['blog_title'] ?></h3>
                    </div>
                    </a>
                </div>
                <div class="card-body">
                    <div class="infos">
                            <span><i class="fas fa-calendar-alt text-gray"></i>&nbsp; <?php echo $row_old['time']  ?></span>&nbsp;&nbsp;
                            <span> <?php echo $count  ?> Comments</span>
                    </div>
                </div>
        </div>
        <?php  }     ?>