<?php require 'dbconfig.php';

date_default_timezone_set('Asia/Kolkata');
$TIME =date("G:i:s A");
$DATE= date("d/m/Y");
// echo 'TIME '.$TIME.',DATE '.$DATE;
$Start_time = $DATE." ".$TIME;
$score = isset($_POST['score'])?$_POST['score']:'';
//$Start_time = isset($_POST['Start_time'])?$_POST['Start_time']:'';
$scoreper = isset($_POST['scoreper'])?$_POST['scoreper']:'';
$quiz_id = isset($_POST['quiz_id'])?$_POST['quiz_id']:'';
$id = isset($_POST['id'])?$_POST['id']:'';
$can_name = isset($_POST['can_name'])?$_POST['can_name']:'';
$client_id = isset($_POST['client_id'])?$_POST['client_id']:'';
$email = isset($_POST['email'])?$_POST['email']:'';
$quiz_name = isset($_POST['quiz_name'])?$_POST['quiz_name']:'';
$fileName = isset($_POST['fileName'])?$_POST['fileName']:'';
$durmin=isset($_POST['durmin'])?$_POST['durmin']:'';
$dursec=isset($_POST['dursec'])?$_POST['dursec']:'';
$quespri = isset($_POST['quespri'])?$_POST['quespri']:'';
$anspri = isset($_POST['anspri'])?$_POST['anspri']:'';
$invitation_id = isset($_POST['invitation_id'])?$_POST['invitation_id']:'';

$quesstr= serialize( $quespri );
$ansstr= serialize( $anspri );
$sql = "INSERT INTO `results` (`quiz_id`,`cid`,`can_name`,`durmin`,`dursec`,`quiz_name`,`correct_score`,`Email`,`scoreper`,`Start_time`,`video_link`,`id`,`ques`,`answer`) 
        VALUES ('$quiz_id','$client_id','$can_name','$durmin','$dursec','$quiz_name','$score','$email','$scoreper','$Start_time','https://knockonbrain.com/php/test/upload/$fileName','$id','$quesstr','$ansstr')";

$result = mysqli_query($conn,$sql);

if ($result) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$status="Attempted";
if($id!=0){
    
$sql2 = "UPDATE details
SET STATUS ='$status'
WHERE id=$id";
$result2 = mysqli_query($conn,$sql2);
}
$condition = mysqli_query($conn,"SELECT count(*) FROM CL_CANS WHERE cid=$client_id and Email='$email'");
$data = mysqli_fetch_array($condition);
$count= $data[0];

if($count==0){
    $sqlnew= "INSERT INTO `CL_CANS` (`cid`,`can_name`,`Email`) VALUES ('$client_id','$can_name','$email')";
    $resultnew = mysqli_query($conn,$sqlnew);
    
    if ($resultnew)
        echo "New record created successfully";
    else
        echo "Error: " . $sqlnew . "<br>" . $conn->error;
}

// $sql3="Select * from `test` where invitation_id='$invitation_id'";
// $result3=mysqli_query($conn,$sql3);
// $d=mysqli_fetch_array($result3);
// $one=$d['mcq_1'];
// $two=$d['mcq_2'];
// $three=$d['mcq_3'];
// $four=$d['mcq_4'];
// if($quiz_id==$one or $quiz_id==$two or $quiz_id==$three or $quiz_id==$four){
    $s1="UPDATE test set test1_status='Attempted' WHERE invitation_id='$invitation_id' and mcq_1='$quiz_id'";
    $r1=mysqli_query($conn,$s1);
    
    $s2="UPDATE test set test2_status='Attempted' WHERE invitation_id='$invitation_id' and mcq_2='$quiz_id'";
    $r2=mysqli_query($conn,$s2);
    
    $s3="UPDATE test set test3_status='Attempted' WHERE invitation_id='$invitation_id' and mcq_3='$quiz_id'";
    $r3=mysqli_query($conn,$s3);
    
     $s4="UPDATE test set test4_status='Attempted' WHERE invitation_id='$invitation_id' and mcq_4='$quiz_id'";
    $r4=mysqli_query($conn,$s4);
    
    if($r1 or $r2 or $r3 or $r4)echo "Record Udated successfullt";
    else
//}

$conn->close();
?>