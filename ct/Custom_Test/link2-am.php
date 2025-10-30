<?php
    include '../../user/data.php';
    include('config.php');
    session_start();
    
     $invitation_id = $_GET['invitation_id'];
     

     
    $cid = $_GET['cid'];
     $codeid = $_GET['codeid'];
    $emailcode = $_GET['email'];
    $lg2 = $_GET['lg2'];
    
    $attempt=mysqli_query($con,"SELECT count(*) FROM `code_result` WHERE id=$codeid and email='$emailcode'");
    $data_attempt = mysqli_fetch_array($attempt);
    
    $ques = array();
    $ques[0] = $_GET['qid1'];
    $ques[1] = $_GET['qid2'];
    
    $sql_code_attempt = "SELECT COUNT(*) FROM code_result WHERE cid = '$cid' AND email = '$emailcode' AND lg2 = '$lg2'";
    $result_code_attempt = mysqli_query($con, $sql_code_attempt);
    $row_code_attempt = mysqli_fetch_row($result_code_attempt);
    
    if ( $row_code_attempt[0] == 0 ){ //If not attempted question
        // if($data_attempt[0]<2){
            header("location:index-am.php?invitation_id=$invitation_id&lang=$lg2&qid=$ques[0]");
            date_default_timezone_set( 'Asia/Kolkata' ); 
            $_SESSION['TIMER'] = time() + 1200;
        // }
        // else//Overall attempts over
        // {
            // echo '<script type="text/javascript">';
            // echo 'alert("Overall attempts over");';
            // echo 'window.location.href = "test-am.php?invitation_id='.$invitation_id.'";';
            // echo '</script>';
            
        // }
    }
    else {   //if attempted
        echo '<script type="text/javascript">';
        echo 'alert("Already attempted!");';
        echo 'window.location.href = "test-tk.php?invitation_id='.$invitation_id.'";';
        echo '</script>';
    }
?>



<?php 
//include( 'config.php' ) ?>-->
<?php
// session_start();
// $codeid=$_SESSION['codeid'];
// $emailcode=$_SESSION['email'];
// $attempt=mysqli_query($con,"SELECT count(*) FROM `code_result` WHERE id=$codeid and email='$emailcode'");
// $data_attempt = mysqli_fetch_array($attempt);
// $ques = array();
// $ques[0] = $_SESSION['qid1'];
// $ques[1] = $_SESSION['qid2'];
// if ( $_SESSION['enable2'] != 0 ){   //If already attempted question
// if($data_attempt[0]<2){
//     header('location:index.php?qid=' .$ques[1].'&codeid= '.$codeid. ' ');
//     date_default_timezone_set( 'Asia/Kolkata' ); 
//     $_SESSION['TIMER'] = time() + 1200;
// }
//     else//Overall attempts over
//     {
//         echo '<script type="text/javascript">';
//         echo 'alert("Overall attempts over");';
//         echo 'window.location.href = "test.php";';
//         echo '</script>';
        
//     }
// } 
// else {   //if not attempted
//     //header('location:test.php');
//     echo '<script type="text/javascript">';
//     echo 'alert("Already attempted!");';
//     echo 'window.location.href = "test.php";';
//     echo '</script>';
// }
?>