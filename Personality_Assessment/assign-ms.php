<?php 
include( 'config.php' );
?> 
<?php
session_start();
function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if(isMobile()){
    echo "<script>location.href='mobilerror.php';</script>";
}
$invitation_id=$_GET['invitation_id'];
$newemail=$_SESSION['newemail'];
$email=$_SESSION['email'];

 $query = "Select * from `test` where invitation_id='$invitation_id' ";
    $res=mysqli_query($con,$query);
    $row=mysqli_fetch_assoc($res);
if ( empty( $_SESSION['invitation_id'] ) )
   $_SESSION['invitation_id'] = $invitation_id;
if ( empty( $_SESSION['email'] ) )
   $_SESSION['email'] = $row['email'];
if ( empty( $_SESSION['cid'] ) )
 $_SESSION['cid'] = $row['cid'];
 if ( empty( $_SESSION['id'] )) 
  $_SESSION['id'] = $row['psycho'];
if ( empty( $_SESSION['flag'] )) 
  $_SESSION['flag'] = $_GET['f'];
//if($_SESSION['email']=="") header("location:https://knockonbrain.com/");
//if($invitation_id!='')header("location:https://knockonbrain.com/");
$qu = array(
'cid' => $_SESSION['cid'], 
'id' => $row['psycho'],
'm1' => $_SESSION['email']
);
    $id101=$qu['id'];
    $email101=$qu['m1'];
  $attempt=mysqli_query($con,"SELECT count(*) FROM `mbti_result` WHERE ID101=$id101 and email='$email101'");
    $data_attempt = mysqli_fetch_array($attempt);
   

date_default_timezone_set("Asia/Kolkata");
    $curDate =date("Y-m-d H:i");
   // $result_id=$_GET['id'];
   $result_id=$row[3];
   

// echo $qu;
if($row['exp_date'] >= $curDate || $row[3]==""){    
      if($data_attempt[0]<1){
        
        if($qu['m1']=='')
        {
          $da=http_build_query($qu);
            header("Location:newemail.php?$da");
           
        }  
        else{
        if ( isset( $_GET['start'] ) ) { //When start button is pressed
       
        $priname=$_GET['can_name'];
       // if($invitation_id!='')header("location:https://knockonbrain.com/");
        //https://knockonbrain.com/ct/Custom_Test/start-am.php?invitation_id=208
        header( "location:question-ms.php? can_name=".$priname );
            date_default_timezone_set( 'Asia/Kolkata' ); 
            $_SESSION['TIMER'] = time() + 1800; //Allocating Time as 40 min (60*40) 
            $_SESSION['start_time'] = date( 'Y-m-d H:i:s' );
        }
        }
      }
        else{
        header( 'location:https://knockonbrain.com/attemptsover.php' );
        }
    }
else{

   header( 'location:https://knockonbrain.com/expirytest.php' );

}
?>
