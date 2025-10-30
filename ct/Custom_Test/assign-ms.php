<!--<?php include( 'config.php' ) ?> -->
// <?php
// session_start();
// include '../../user/data.php';
// date_default_timezone_set("Asia/Kolkata");
// $invitation_id=$_GET['invitation_id'];

// if ( isset( $_GET['start'] ) ) { //When start button is pressed
//     header( 'location:test.php' );
//     //date_default_timezone_set( 'Asia/Kolkata' ); 
// //    $_SESSION['TIMER'] = time() + 2400; //Allocating Time as 20 min (60*40)
//     $_SESSION['start_time'] = date( 'Y-m-d H:i:s' );
    
    
//      $query="Select * from `test` where invitation_id='$invitation_id' ";
//     //  $result = mysqli_query($con1, $query);
//     //  $arr = mysqli_fetch_row($result);
//     $stmt = $con->prepare($query);
//     $stmt->execute();
//     $arr = $stmt->fetch();
//     $lang=$arr['lang'];
    
//     //fetch id of code test
//     $sql1="SELECT id FROM code_details WHERE lang='$lang'";
//     //  $stmt1 = mysqli_query($con1, $sql1);
//     //  $resultid = mysqli_fetch_row($stmt1);
//     $stmt1=$con->prepare($sql1);
//     $stmt1->execute([$cid,$date]);
//     $resultid=$stmt1->fetch();
//     $_SESSION['codeid']=$resultid['id'];


// //if ( empty( $_SESSION['cid'] ) )
//   $_SESSION['cid'] = $arr['cid']; //Assigning client ID
// if ( empty( $_SESSION['exp'] ) )
//   $_SESSION['exp'] = $arr['exp_date']; //Assigning expiry date
// if ( empty( $_SESSION['email'] ) )
//   $_SESSION['email'] = $_GET['m1']; //Assigning candidate email ID
// if(isset($arr['lang'])){
// $_SESSION['codingtest']=1;

// $_SESSION['main-lang'] = $arr['lang']; //Assigning default lang given by client
// $_SESSION['count'] = 0;
// $_SESSION['lg1'] = '';
// $_SESSION['lg2'] = '';
// $_SESSION['fn1'] = '';
// $_SESSION['fn2'] = '';
// $sql = "SELECT qid FROM code_question WHERE qid>0 AND qid<6 ORDER BY RAND() LIMIT 2;"; //Selection 2 questions randomly
// $ques = array();
// $result = $con->query( $sql );
// if ( $result->num_rows > 0 ) {
//     while( $row = $result->fetch_assoc() ) {
//         array_push( $ques, $row['qid'] );
//     }
// }
// //$con->close();
// $_SESSION['qid1'] = $ques[0]; 
// $_SESSION['qid2'] = $ques[1];
// $_SESSION['code1'] = $ques[0];
// $_SESSION['code2'] = $ques[1];
// $_SESSION['enable1'] = 1;  
// $_SESSION['enable2'] = 1;
// }
// $mcqid=array();
// $mcqarr=array();

// //FETCHING MCQ NAMES
// $q1=$arr['mcq_1'];
// if($q1!='')array_push($mcqid,$q1);
// $sql1="SELECT category FROM `exam_category` WHERE id=$q1";
// $stmt1=$con->prepare($sql1);
// $stmt1->execute();
// $result=$stmt1->fetch();
// if($result['category']!='')array_push($mcqarr,$result['category']);

// $q2=$arr['mcq_2'];
// if($q2!='')array_push($mcqid,$q2);
// $sql1="SELECT category FROM `exam_category` WHERE id=$q2";
// $stmt1=$con->prepare($sql1);
// $stmt1->execute();
// $result=$stmt1->fetch();
// if($result['category']!='')array_push($mcqarr,$result['category']);

// $q3=$arr['mcq_3'];
// if($q3!='')array_push($mcqid,$q3);
// $sql1="SELECT category FROM `exam_category` WHERE id=$q3";
// $stmt1=$con->prepare($sql1);
// $stmt1->execute();
// $result=$stmt1->fetch();
// if($result['category']!='')array_push($mcqarr,$result['category']);

// $q4=$arr['mcq_4'];
// if($q4!='')array_push($mcqid,$q4);
// $sql1="SELECT category FROM `exam_category` WHERE id=$q4";
// $stmt1=$con->prepare($sql1);
// $stmt1->execute();
// $result=$stmt1->fetch();
// if($result['category']!='')array_push($mcqarr,$result['category']);


// if(isset($mcqarr)){
//     $tid=$mcqid;
//     //echo $tid;
//      $_SESSION['mcqid']=$mcqid;
//     $_SESSION['mcqtest']=$mcqarr;
//     $n=sizeof($mcqid);
//     for($i=0;$i<$n;$i=$i+1){
        
//         $t=$tid[$i];
//         $getname='name'.$t;
//         $_SESSION[$getname] = 1;
//         //echo "Hello";
//         //echo $getname;
//     }
// }
// if(isset($arr['pyscho'])){
//     $_SESSION['psychoid']=$arr['psycho'];
//     $_SESSION['psychotest']=$arr['psycho'];
//     $_SESSION['nameMBTI']=1;
//     $_SESSION['nameOCEAN']=1;
// }

//echo $_SESSION['codingtest'];

//?>

<?php include( 'config.php' ) ?> 
<?php
session_start();

date_default_timezone_set("Asia/Kolkata");

// if ( isset( $_GET['start'] ) ) { //When start button is pressed
    header( 'location:test-ms.php' );
    //date_default_timezone_set( 'Asia/Kolkata' ); 
//    $_SESSION['TIMER'] = time() + 2400; //Allocating Time as 20 min (60*40)
    $_SESSION['start_time'] = date( 'Y-m-d H:i:s' );
    $_SESSION['codeid']=$codeid;
// }
if ( empty( $_SESSION['cid'] ) )
  $_SESSION['cid'] = $cid; //Assigning client ID
if ( empty( $_SESSION['exp'] ) )
  $_SESSION['exp'] = $exp; //Assigning expiry date
if ( empty( $_SESSION['email'] ) )
  $_SESSION['email'] = $m1; //Assigning candidate email ID
if(isset($lang)){
    //echo "hiii";
$_SESSION['codingtest']=1;
//echo $_SESSION['codingtest'];
$_SESSION['main-lang'] = $lang; //Assigning default lang given by client
$_SESSION['count'] = 0;
$_SESSION['lg1'] = '';
$_SESSION['lg2'] = '';
$_SESSION['fn1'] = '';
$_SESSION['fn2'] = '';
$sql = "SELECT qid FROM code_question WHERE qid>0 AND qid<6 ORDER BY RAND() LIMIT 2;"; //Selection 2 questions randomly
$ques = array();
$result = $con->query( $sql );
if ( $result->num_rows > 0 ) {
    while( $row = $result->fetch_assoc() ) {
        array_push( $ques, $row['qid'] );
    }
}
$con->close();
$_SESSION['qid1'] = $ques[0]; 
$_SESSION['qid2'] = $ques[1];
$_SESSION['code1'] = $ques[0];
$_SESSION['code2'] = $ques[1];
$_SESSION['enable1'] = 1;  
$_SESSION['enable2'] = 1;
}

if(isset($tid)){
    //$tid=$tid;
    //echo $tid;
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
if(isset($type)){
    $_SESSION['psychoid']=$psychoid;
    $_SESSION['psychotest']=$type;
    $_SESSION['nameMBTI']=1;
    $_SESSION['nameOCEAN']=1;
}

//echo $_SESSION['codingtest'];

?>

