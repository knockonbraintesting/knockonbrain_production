<?php 
include( 'config.php' );
?> 
<?php
session_start();
$invitation_id=$_GET['invitation_id'];
$newemail=$_SESSION['newemail'];
$email=$_SESSION['email'];

$att=mysqli_query($con,"SELECT cid,email FROM `test` WHERE invitation_id='$invitation_id'");
$data_test = mysqli_fetch_array($att);
$cid=$data_test[0];

//if(isset($cid))header("location:https://knockonbrain.com/");
if(isset($newemail))
   $m1=$_SESSION['newemail'];
else
  $m1=$_SESSION['email'];
//if($m1=='null')$m1=$newemail;

$psychoid=$_SESSION['psychoid'];

$t=$_SESSION['psychotest'];
$f=$_GET['f'];
if($_SESSION['psychotest'] == "MBTI")
    {
        $type = "https://knockonbrain.com/Personality_Assessment/start-ms.php";
    }
    else
    {
        $type="https://test.knockonbrain.com/start/";
    }
$getname='name'.$t;
$attempt=mysqli_query($con,"SELECT count(*) FROM `mbti_result` WHERE ID101=$psychoid and email='$m1'");
$data_attempt = mysqli_fetch_array($attempt);
if ( $_SESSION[$getname] == 0 ){   //If already attempted question
        echo '<script type="text/javascript">';
        echo 'alert("Already attempted!");';
        echo 'window.location.href = "https://knockonbrain.com/ct/Custom_Test/test-am.php?invitation_id='.$invitation_id.'";';
        echo '</script>';
    } 
    else {   //if not attempted
        $_SESSION[$getname] = 0;
        if($data_attempt[0]<1){
           // header("location:https://knockonbrain.com/");
        // header("location:$type?cid=$cid&id=$psychoid&m1=$m1&f=1&invitation_id=$invitation_id");
        //  header("location:$type?id=$psychoid&f=1&invitation_id=$invitation_id");
        header("location:$type?f=1&invitation_id=$invitation_id");
        }
       else{
         echo '<script type="text/javascript">';
        echo 'alert("Overall attempts over");';
        echo 'window.location.href = "https://knockonbrain.com/ct/Custom_Test/test-am.php?invitation_id='.$invitation_id.'";';
        echo '</script>';
        }
    }

?>