<?php

# Getting comments from database to browser 

session_start();

include_once './php/config.php';
// include '../admin/';
$_SESSION['blog_id'];
global $ad_rank;
if (isset($_SESSION['admin_id'])) {
    $sql_admin = mysqli_query($conn, "SELECT * FROM admintable WHERE unique_id = {$_SESSION['unique_id']}");
    $fetchAdmin = mysqli_fetch_assoc($sql_admin);

    $ad_rank = $fetchAdmin['admin_rank'];
}

$sql_comment = $conn->query("SELECT * FROM comments WHERE blog_id = {$_SESSION['blog_id']} ORDER BY commentID DESC");

// $num_comments = mysqli_num_rows($sql_comment);
if ($sql_comment) {
    while ($data = mysqli_fetch_assoc($sql_comment)) {

      $userID = $data['userID'];
        $adID = $data['uniqueID'];

        if ($adID !== '0') {
            $sql_user = $conn->query("SELECT* FROM admintable WHERE unique_id = $adID");
            $data1 = mysqli_fetch_assoc($sql_user);

            // echo $ad_rank = $data1['admin_rank'];
            $img = './admin/Uploads/' . $data1['img'] . '';
        } else {
            $sql_user = $conn->query("SELECT* FROM register WHERE unique_id = $userID");
            $data1 = mysqli_fetch_assoc($sql_user);

            $img = './php/Upload/' . $data1['img'] . "";
        }

        $data1;
        $button = '';
        $button2 = '';
        $commentID = $data['commentID'];
        // echo $_SESSION['id'];
        // echo $_SESSION['admin_id'];
        if (isset($_SESSION['id']) && $userID == $_SESSION['unique_id']) {
            $commentID = $data['commentID'];
            $button = '<a href="javascript:void(0)' . $data['commentID'] . '" class="btn btn-danger" onclick="$(`#commentID`).val(' . $commentID . '); $(`#commentID2`).val(``)" data-target="#commentDelete" data-toggle="modal"> <i class="fa fa-trash" data-commentID="' . $data['commentID'] . '"></i> </a>';
            $button2 = '<a href="edit_comment.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $data['blog_id'] . '" class="btn btn-default"> <i class="fas fa-pen"></i> </a>';
        }

        // To be continued
        if (isset($_SESSION['admin_id']) && $ad_rank == "main_admin") {
            $button = '<a href="javascript:void(0)" class="btn btn-default" onclick="$(`#commentID`).val(' . $commentID . '); $(`#commentID2`).val(``)"" data-commentID="' . $data['commentID'] . '" data-Comment="' . $data['commentID'] . '" data-target="#commentDelete" data-toggle="modal">  <i class="fa fa-trash" onclick="target(this)" data-commentID="' . $data['commentID'] . '"></i> </a>';
        } elseif (isset($_SESSION['admin_id'])) {
            // $button = '<a href="" class="btn btn-default" onlick="" data-target="#commentDelete" data-toggle="modal">  <i class="fa fa-trash"></i> </a>';
        }

        if (isset($_SESSION['admin_id']) && $adID == $_SESSION['unique_id']) {
            $button2 = '<a href="edit_comment.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $data['blog_id'] . '" class="btn btn-success"> <i class="fas fa-pen"></i> </a>';
        } elseif (isset($_SESSION['admin_id']) && $adID !== $_SESSION['admin_id']) {
        }

        $report;

        if (isset($_SESSION['id'])) {
            $report = '<a href="report.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $data['blog_id'] . '&&user_id=' . $data['userID'] . ' &&ad_id=' . $data['uniqueID'] . '&&reply_id=0" class="text-danger ml-5">Report</a>';
        }
        if($userID == $_SESSION['unique_id']) {
            $report = '';
        }


        $response = '
        <div class="comment">
        <div class="d-flex">
        <img src="' . $img . '" class="img-fluid rounded-circle mr-2" style="width: 25px; height: 25px">
                <div class="user">' . $data1['FirstName']  . " " . $data1['LastName']  . ' &nbsp;<span class="time">' . $data['createdOn'] . '</span>
                ' . $button2 . '
                ' . $button . '
                </div>
            </div>
           <div class="userComment" style="font-size: 18px">' . $data['comment'] . '</div>
           <div class="reply"><a href="replyPage.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $_SESSION['blog_id'] . '" id="replyID" data-commentID="' . $data['commentID'] . '" onclick="reply(this)">REPLY</a> ' . $report . ' </div>

           <div class="replies">
        
           ';
        global $conn;
        $sqlReply = $conn->query("SELECT * FROM replies WHERE blogID = {$_SESSION['blog_id']} AND commentID = {$data['commentID']}");


        while ($dataR = mysqli_fetch_assoc($sqlReply)) {
            $repID = $dataR['userID'];
            $repIDAd = $dataR['uniqueID'];

            if ($repIDAd == '0') {
                $sql_fetcher = $conn->query("SELECT* FROM register WHERE unique_id = $repID");
                $dataL = mysqli_fetch_assoc($sql_fetcher);
                $img = './php/Upload/' . $dataL['img'] . "";
                // $button = '<a href="javascript:void(0)" class="btn btn-danger" data-target="#commentDelete" data-toggle="modal"> <i class="fa fa-trash" onclick="target(this)" data-commentID="'.$data['commentID'].'"></i> </a>';
                // $button2 = '<a href="edit_comment.php?comment_id='.$data['commentID'].'&&blog_id='.$data['blog_id'].'" class="btn btn-default"> <i class="fas fa-pen"></i> </a>';

            } else {
                $sql_fetcher = $conn->query("SELECT* FROM admintable WHERE admin_id = $repIDAd");
                $dataL = mysqli_fetch_assoc($sql_fetcher);
                $img = './admin/Uploads/' . $dataL['img'] . '';
            }

            $replyID = $dataR['replyID'];


            $userRepID = $dataR['userID'];
            $adRepID = $dataR['uniqueID'];

            if (isset($_SESSION['id']) && $userRepID == $_SESSION['unique_id']) {
                $button = '<a href="javascript:void(0)" class="btn btn-danger" onclick="$(`#commentID2`).val(' . $replyID . '); $(`#commentID`).val(``)" data-target="#commentDelete" data-toggle="modal"> <i class="fa fa-trash" onclick="target(this)" data-commentID="' . $dataR['replyID'] . '"></i> </a>';
                $button2 = '<a href="edit_comment.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $data['blog_id'] . '&&reply_id=' . $dataR['replyID'] . '" class="btn btn-default"> <i class="fas fa-pen"></i> </a>';
            }
            if (isset($_SESSION['admin_id']) && $repIDAd == $_SESSION['unique_id']) {
                $button2 = '<a href="edit_comment.php?comment_id=' . $data['commentID'] . '&&blog_id=' . $data['blog_id'] . '" class="btn btn-success"> <i class="fas fa-pen"></i> </a>';
            }
            if (isset($_SESSION['admin_id']) /*&& $ad_rank !== NULL*/) {
                $button = '<a href="javascript:void(0)" class="btn btn-default" onclick="$(`#commentID2`).val(' . $replyID . '); $(`#commentID`).val(``)" data-commentID="' . $dataR['replyID'] . '"  data-target="#commentDelete" data-toggle="modal">  <i class="fa fa-trash" onclick="target2(this)" data-replyID="' . $dataR['replyID'] . '"></i> </a>';
            }

            if (isset($_SESSION['id'])) {
                $report = '<a href="report.php?comment_id=0&&reply_id=' . $dataR['replyID'] . '&&blog_id=' . $data['blog_id'] . '&&user_id=' . $data['userID'] . ' &&ad_id=' . $data['uniqueID'] . '" class="text-danger ml-5">Report</a>';
            } 
            if($userRepID == $_SESSION['unique_id']){
                $report = '';
            }

            $response .= '
              <div class="reply mt-4">
                <div class="d-flex">
                <img src="' . $img . '" class="img-fluid rounded-circle mr-2" style="width: 25px; height: 25px">
                <div class="user">' . $dataL['FirstName']  . " " . $dataL['LastName']  . ' to ' . $dataR['ref_name'] . '  &nbsp; <span class="time">' . $data['createdOn'] . '
                </span>
                ' . $button2 . '
                ' . $button . '
                </div>
                </div>
                <div class="">' . $dataR['reply'] . '</div>
                <a href="SecReplyPage.php?reply_id=' . $dataR['replyID'] . '&&comment_id=' . $data['commentID'] . '&&blog_id=' . $dataR['blogID'] . '" class="btn btn-primary"> Reply</a>' . $report . '
              </div>
              ';
        }
        $response .= '
            </div>
        </div>
        ';
        echo ($response);
    }
}
