<?php
    include '../../user/data.php';
    include('config.php');
    session_start();
    
    // $invitation_id = $_GET['invitation_id'];
    
    // $cid = $_GET['cid'];
    //  $codeid = $_GET['codeid'];
    // $emailcode = $_GET['email'];
    // $lg1 = $_GET['lg1'];
    
    
    // $ques = array();
    // $ques[0] = $_GET['qid1'];
    // $ques[1] = $_GET['qid2'];
    // $q1=$ques[0];
    // $q2=$ques[0];
    
    // $sql_code_attempt = "SELECT COUNT(*) FROM code_result WHERE cid = '$cid' AND email = '$emailcode' AND lg1 = '$lg1'";
    // $result_code_attempt = mysqli_query($con, $sql_code_attempt);
    // $row_code_attempt = mysqli_fetch_row($result_code_attempt);
    
    // if ( $row_code_attempt[0] == 0 ){ //If not attempted question
    //     // if($data_attempt[0]<2){
    //         header("location:index-am.php?invitation_id=$invitation_id&lang=$lg1&qid=$q1");
    //         date_default_timezone_set( 'Asia/Kolkata' ); 
    //         $_SESSION['TIMER'] = time() + 1200;
    //     // }
    //     // else//Overall attempts over
    //     // {
    //         // echo '<script type="text/javascript">';
    //         // echo 'alert("Overall attempts over");';
    //         // echo 'window.location.href = "test-am.php?invitation_id='.$invitation_id.'";';
    //         // echo '</script>';
            
    //     // }
    // }
    $codeid=$_SESSION['codeid'];
$emailcode=$_SESSION['email'];
$attempt=mysqli_query($con,"SELECT count(*) FROM `code_result` WHERE id=$codeid and email='$emailcode'");
$data_attempt = mysqli_fetch_array($attempt);
$ques = array();
$ques[0] = $_SESSION['qid1'];
$ques[1] = $_SESSION['qid2'];

if ( $_SESSION['enable1'] != 0 ){ //If already attempted question
    if($data_attempt[0]<2){
        header('location:index-am-copy.php?qid=' .$ques[0].'&codeid= '.$codeid. ' ');
        date_default_timezone_set( 'Asia/Kolkata' ); 
        $_SESSION['TIMER'] = time() + 1200;
    }
    else//Overall attempts over
    {
        echo '<script type="text/javascript">';
        echo 'alert("Overall attempts over");';
        echo 'window.location.href = "test.php";';
        echo '</script>';
        
    }
} 
    else {   //if attempted
        echo '<script type="text/javascript">';
        echo 'alert("Already attempted!");';
        echo 'window.location.href = "test-tk.php?invitation_id='.$invitation_id.'";';
        echo '</script>';
    }
?>