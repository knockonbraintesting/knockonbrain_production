<?php 
    include( 'config.php' );
    include '../../user/data.php';
    session_start();
    
     $invitation_id=$_GET['invitation_id'];
    $newemail=$_GET['newemail'];
    
      $data = array('invitation_id'=>$invitation_id, 'newemail'=>$newemail);
    $build=http_build_query($data);
    header("Location:test-am-copy.php?$build");
    
    date_default_timezone_set("Asia/Kolkata");
    

$sql = "SELECT cid,email,date,exp_date,mcq_1,mcq_2,mcq_3,mcq_4,lang,psycho FROM test WHERE `invitation_id` = '$invitation_id'";
$rez = $con->query($sql);
//if($rez->num_rows>0)header("Location:knockonbrain.com");
 $row = $rez->fetch_assoc();
// $c=$row['cid'];
// $d=$row['date'];
// $e=$row[]

// $sqlss="INSERT INTO code_details(cid,date,email,exp_date, lang) VALUES("$row['cid']",:timestamp,:d,:exp, :lang)";
// $stmt=$con->prepare($sqlss);
// $stmt->execute(['cid'=>$row['cid'],'timestamp'=>$row['date'],'d'=>$row['email'],'exp'=>$row['exp_date'], 'lang'=>$row['lang']]);


// $sid = "SELECT id  FROM code_details WHERE cid='$c' and date='$d'";
// $rid = $con->query($sid);
// $aid = $rid->fetch_assoc();
// $_SESSION['codeid']=$aid['id'];

$tid = array();
$i = 0;

if ($row['mcq_1']) {
   
    $tid[$i] = $row['mcq_1'];
    // echo"<h1> hwllo $tid[$i] </h1>";
    $i++;
}

if ($row['mcq_2']) {
    $tid[$i] = $row['mcq_2'];
    // echo"<h1> hello $tid[$i] </h1>";
    $i++;
}

if ($row['mcq_3']) {
    $tid[$i] = $row['mcq_3'];
    $i++;
}

if ($row['mcq_4']) {
    $tid[$i] = $row['mcq_4'];
}


  $_SESSION['newemail']=$newemail;
  $_SESSION['invitation_id']=$invitation_id;
  $_SESSION['date']=$row['date'];
  
 //$_SESSION['mansi']=$row[0];
 
  $_SESSION['email']=$row['email'];
 if($row['email']=='null')$_SESSION['email']=$newemail;
    $_SESSION['start_time'] = date( 'Y-m-d H:i:s' );
    
if ( empty( $_SESSION['cid'] ) )
  $_SESSION['cid'] = $row['cid']; //Assigning client ID
if ( empty( $_SESSION['exp'] ) )
  $_SESSION['exp'] = $row['exp_date']; //Assigning expiry date
if ( empty( $_SESSION['lang'] ) )
    $_SESSION['lang']=$row['lang'];
if(isset($row['lang'])){
$_SESSION['codingtest']=1;
$_SESSION['main-lang'] = $row['lang']; //Assigning default lang given by client
$_SESSION['count'] = 0;
$_SESSION['lg1'] = '';
$_SESSION['lg2'] = '';
$_SESSION['fn1'] = '';
$_SESSION['fn2'] = '';
$sqli = "SELECT qid FROM code_question WHERE qid>0 AND qid<6 ORDER BY RAND() LIMIT 2;"; //Selection 2 questions randomly
$ques = array();
$results = $con->query( $sqli );
if ( $results->num_rows > 0 ) {
    while( $rows = $result->fetch_assoc() ) {
        array_push( $ques, $rows['qid'] );
    }
}

$_SESSION['qid1'] = $ques[0]; 
$_SESSION['qid2'] = $ques[1];
$_SESSION['code1'] = $ques[0];
$_SESSION['code2'] = $ques[1];
$_SESSION['enable1'] = 1;  
$_SESSION['enable2'] = 1;
}

if(sizeof($tid)>0){
  // $tid=$_GET['tid'];
    echo "hello :$tid";
    $_SESSION['tid']=$tid;
    $_SESSION['mcqid']=$tid;
    $_SESSION['mcqtest']=$tid;
    $n=sizeof($tid);
    for($i=0;$i<$n;$i=$i+1){
        
        $t=$tid[$i];
        $getname='name'.$t;
        $_SESSION[$getname] = 1;
        //echo "Hello";
        //echo $getname;
    }
}
if(isset($row['psycho'])){
    $_SESSION['psychoid']=$row['psycho'];
    $_SESSION['psychotest']=$row['psycho'];
    $_SESSION['nameMBTI']=1;
    $_SESSION['nameOCEAN']=1;
}
$con->close();
// //echo $_SESSION['codingtest'];

// echo "$codeid"

?>

