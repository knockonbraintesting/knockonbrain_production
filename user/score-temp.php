<?php
  session_start();
    $cid=$_SESSION['ID'];
    require('data.php');
?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#fetchscore").change(function(){
				var selected=$(this).val();
				$("#ttable").load("search2.php",{selected_score : selected});
			});
		
	});
</script>
<?php
$test = $_POST['selected_test'];
$_SESSION['testName'] = $test;
?>
<select name="fetchscore" class="form-control" id="fetchscore">
    <option class="opt" value="" disabled="" selected="">Select Score</option>
    <?php
    // $test = $_POST['selected_test'];
   // echo "$test";
//     $query= "SELECT result_id, can_name, scoreper FROM results WHERE quiz_name='$test' AND cid = '$cid' ORDER BY Start_time DESC";
// 	$result=mysqli_query($con1,$query);
    
//     while($row=mysqli_fetch_array($result))
//     {
    ?>
        <option class="opt" value="40">More than 40</option>
        <option class="opt" value="50">More than 50</option>
        <option class="opt" value="60">More than 60</option>
        <option class="opt" value="70">More than 70</option>
        <option class="opt" value="80">More than 80</option>
        <option class="opt" value="90">More than 90</option>
	<?php
   // }
    ?>
</select>    
						
<!--<table  class="table table-striped table-responsive">-->
<!--	<tr>-->
		<!--<th style="padding-right: 0px">S.No.</th>-->
  <!--      <th style="padding-right: 0px">Name</th>						-->
  <!--      <th style="padding-right: 0px">Test-1</th>-->
<!--        <th style="padding-right: 15px">S.No.</th>-->
<!--        <th style="padding-right: 0px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E-mail</th>						-->
<!--        <th style="padding-right: 10px">MCQ Test-1</th>-->
<!--        <th style="padding-right: 10px">MCQ Test-2</th>-->
<!--        <th style="padding-right: 10px">MCQ Test-3</th>-->
<!--        <th style="padding-right: 0px">MCQ Test-4</th>-->
<!--        <th style="padding-right: 30px">Coding</th>-->
        <!--<th style="padding-right: 20px;">Psychometric</th>-->
<!--        <th style="padding-left: 5px">Status</th>-->
<!--	</tr>-->
<?php
// $db = new db;

// $result1=$db->getRecordsWhere($_POST['selected_test']);
// $score = $_POST['selected_score'];
// $query="SELECT quiz_name, Email, scoreper, FROM results WHERE scoreper >='$score' AND cid='$cid' AND quiz_name='$test' ORDER BY Start_time DESC";
// $result=mysqli_query($con1,$query);
// $sno = 1;
// while($row=mysqli_fetch_array($result)){
// 	echo "<tr>
// 		<td>".$sno."</td>;
// 		<td>".$row['Email']."</td>
// 		<td>".$row['scoreper']."</td>
// 		<td>".$row['quiz_name']."</td>
// 	</tr>";
// 	$sno = $sno + 1;
// }
?>
<!--</table>-->