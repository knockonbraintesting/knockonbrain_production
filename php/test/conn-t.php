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
$expdate= isset($_POST['expdate'])?$_POST['expdate']:'';
$lang= isset($_POST['lang'])?$_POST['lang']:'';
$type= isset($_POST['type'])?$_POST['type']:'';

$quesstr= serialize( $quespri );
$ansstr= serialize( $anspri );
$sql = "INSERT INTO `results` (`quiz_id`,`cid`,`can_name`,`durmin`,`dursec`,`quiz_name`,`correct_score`,`Email`,`scoreper`,`Start_time`,`video_link`,`id`,`ques`,`answer`) 
        VALUES ('$quiz_id','$client_id','$can_name','$durmin','$dursec','$quiz_name','$score','$email','$scoreper','$Start_time','https://knockonbrain.com/php/test/upload/$fileName','$id','$quesstr','$ansstr')";

$result = mysqli_query($conn,$sql);

// $sql_test="INSERT INTO `test` (`id`,`cid`,`email`,`date`,`exp_date`,``,`correct_score`,`Email`,`scoreper`,`Start_time`,`video_link`,`id`,`ques`,`answer`) 
//         VALUES ('$quiz_id','$client_id','$can_name','$durmin','$dursec','$quiz_name','$score','$email','$scoreper','$Start_time','https://knockonbrain.com/php/test/upload/$fileName','$id','$quesstr','$ansstr')";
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

//check if email exist or not in test table
$s_test = mysqli_query($conn,"SELECT * FROM test WHERE email='$email'");
if($data = mysqli_fetch_assoc($s_test)){
    if($lang!=""){
        $sql_u = "UPDATE test
                SET lang ='$lang' and coding_status='Attempted'
                WHERE email=$email";
                
    }else if($type!=""){
        $sql_u = "UPDATE test
                SET type ='$type' and psycho_status='Attempted'
                WHERE email=$email";
        
    }else if($mcq_2==NULL){
        $sql_u = "UPDATE test
                SET mcq_2 ='$quiz_id' and test2_status='Attempted'
                WHERE email=$email";
        
    }else if($mcq_3==NULL){
        $sql_u = "UPDATE test
                SET mcq_3 ='$quiz_id' and test3_status='Attempted'
                WHERE email=$email";
        
    }else{
        $sql_u = "UPDATE test
                SET mcq_4 ='$quiz_id' and test4_status='Attempted'
                WHERE email=$email";
        
    }
    $result_u = mysqli_query($conn,$sql_u);
}else{
    //else we need to insert a new row in test
    if($lang!=""){
       $sql_i="INSERT INTO `test` (`cid`,`email`,`date`,`exp_date`,`mcq_1`,`test1_status`,`mcq_2`,`test2_status`,`mcq_3`,`test3_status`,`mcq_4`,`test4_status`,`lang`,`coding_status`,`pyscho`,`psycho_status`) 
         VALUES ($client_id','$email','$Start_time','$expdate','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','$lang','Attempted','NULL','Not Attempted',)";
                
    }else if($type!=""){
        $sql_i="INSERT INTO `test` (`cid`,`email`,`date`,`exp_date`,`mcq_1`,`test1_status`,`mcq_2`,`test2_status`,`mcq_3`,`test3_status`,`mcq_4`,`test4_status`,`lang`,`coding_status`,`pyscho`,`psycho_status`) 
         VALUES ($client_id','$email','$Start_time','$expdate','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','$type','Attempted',)";
    }else{
        $sql_i="INSERT INTO `test` (`cid`,`email`,`date`,`exp_date`,`mcq_1`,`test1_status`,`mcq_2`,`test2_status`,`mcq_3`,`test3_status`,`mcq_4`,`test4_status`,`lang`,`coding_status`,`pyscho`,`psycho_status`) 
         VALUES ($client_id','$email','$Start_time','$expdate','$quiz_id','Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted','NULL','Not Attempted',)";
    }
    $result_i = mysqli_query($conn,$sql_i); 
}








































$conn->close();
?>