<?php include( 'config.php' ) ?>

<?php
    
    // include 'config.php';
    
    session_start();
    
    $invitation_id = $_GET['invitation_id'];
    $qid = $_GET['qid'];
    
    header("location:test-tk.php?invitation_id=$invitation_id");
    
    $sql = "SELECT cid, email FROM test WHERE invitation_id='$invitation_id' ";
    // $cid='';
    // $email='';
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_row($result);
//     $result = $con->query( $sql );
// if ( $result->num_rows > 0 ) {
//     while( $row = $result->fetch_assoc() ) {
//         $cid = $row['cid'];
//         $email = $row['email'];
//     }
// }
   
    //$qid= $_GET['qid'];
    $cid= $row['cid'];
    $email=$row['email'];
    $myPhpVar= $_COOKIE['myJavascriptVar']; //to store the count variable
     if (!isset($_SESSION['test1']) || empty($_SESSION['test1']))
  {
    $_SESSION['test1']=$myPhpVar;
  }
  else{
    $_SESSION['test2']=$myPhpVar;
  }
    $_SESSION['count']+=$myPhpVar;
    $con->close();
 ?>