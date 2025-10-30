<?php
  session_start();
    $cid=$_SESSION['ID'];
    require('data.php');
?>

<table  class="table table-striped table-responsive">
	<tr>
		<!--<th style="padding-right: 0px">S.No.</th>-->
  <!--      <th style="padding-right: 0px">Name</th>						-->
  <!--      <th style="padding-right: 0px">Test-1</th>-->
        <th style="padding-right: 15px">S.No.</th>
        <th style="padding-right: 0px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E-mail</th>						
        <th style="padding-right: 10px">MCQ Test-1</th>
        <th style="padding-right: 10px">MCQ Test-2</th>
        <th style="padding-right: 10px">MCQ Test-3</th>
        <th style="padding-right: 0px">MCQ Test-4</th>
        <th style="padding-right: 30px">Coding</th>
        <!--<th style="padding-right: 20px;">Psychometric</th>-->
        <th style="padding-left: 5px">Status</th>
	</tr>
<?php
// $db = new db;

// $result1=$db->getRecordsWhere($_POST['selected_test']);
$score = $_POST['selected_score'];
$test= $_SESSION['testName'];
// $test = $_POST['selected_score[1]'];
// $query="SELECT result_id, Email, scoreper,quiz_name FROM results WHERE quiz_name ='$test' AND cid='$cid' ORDER BY Start_time DESC";
$query="SELECT result_id, Email, scoreper,quiz_name FROM results WHERE scoreper >='$score' AND cid='$cid' AND quiz_name= '$test' ORDER BY Start_time DESC";
$result=mysqli_query($con1,$query);
$sno = 1;
while($row=mysqli_fetch_array($result)){
	echo "<tr>
		<td>".$sno."</td>;
		<td>".$row['Email']."</td>
		<td style='color:#59c23c';>".$row['quiz_name']." : ".$row['scoreper']."%</td>
		<td>".$row['scoreper']."</td>
	</tr>";
	$sno = $sno + 1;
}
?>
</table>