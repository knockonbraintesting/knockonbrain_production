<?php

session_start();
require 'config.php';

$invitation_id = $_GET['invitation_id'];
$t = $_GET['tid'];
$lang = $_GET['lang'];
$newemail=$_GET['newemail'];

// $cid=$_GET['cid'];
// $m1=$_GET['m1'];
// $m=$_GET['mcqid'];
// $f=$_GET['f'];

$sql = "SELECT cid, email FROM `test` WHERE `invitation_id` = '$invitation_id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_row($result);
$cid = $row[0];
$email = $row[1];
if($email=='null')$email=$newemail;

// if($lang != '')
// {
//     $sql_code = "SELECT qid FROM code_question WHERE qid>0 AND qid<6 ORDER BY RAND() LIMIT 2;"; //Selection 2 questions randomly
//     $result_code = mysqli_query($con, $sql);
//     $row_code = mysqli_fetch_row($reult_code);
//     $qid1 = $row_code[0];
//     $qid2 = $row_code[1];
// }

// $getname='name'.$t;

$attempt=mysqli_query($con,"SELECT count(*) FROM `results` WHERE cid= '$cid' AND quiz_id='$t' and Email='$email'");
$data_attempt = mysqli_fetch_row($attempt);
    
if ($data_attempt[0] == 1){   //If already attempted question
    echo '<script type="text/javascript">';
    echo 'alert("Already attempted!");';
     echo 'window.location.href = "https://knockonbrain.com/ct/Custom_Test/test-ms.php?invitation_id='.$invitation_id.'&newemail='.$newemail.'";';
      //echo 'window.location.href = "https://knockonbrain.com/ct/Custom_Test/test-am.php?invitation_id=$invitation_id&newemail=$newemail";';
    echo '</script>';
}

else if($data_attempt[0] == 0){
    $data_attempt[0] = 1;
    header("location:https://knockonbrain.com/php/test/index-am.php?invitation_id=$invitation_id&tid=$t&lang=$lang&q1=$qid1&q2=$qid2&flag=1&newemail=$newemail");
}
    
    // else {
    //     // $_SESSION[$getname] = 0;
    //     if($data_attempt[0] == 0){
    //     header("location:https://knockonbrain.com/php/test/index-am.php?cid=$cid&id=$m&tid=$t&m1=$m1&f=1");
    //     }else{
    //          echo '<script type="text/javascript">';
    //         echo 'alert("Overall attempts over");';
    //         echo 'window.location.href = "https://knockonbrain.com/ct/Custom_Test/test-am.php?invitation_id=143";';
    //         echo '</script>';
    //     }
    // }

?>